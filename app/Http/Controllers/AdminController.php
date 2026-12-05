<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Biaya;
use App\Models\PromoBanner;
use App\Models\Ekstrakurikuler;
use App\Models\Registrasi;
use App\Models\TenagaPendidik;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    public function exportRegistrations(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $output = fopen('php://output', 'w');

            if ($output === false) {
                throw new \RuntimeException('Tidak dapat membuka output untuk ekspor CSV.');
            }

            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, [
                'ID',
                'Nama Lengkap',
                'NISN',
                'Tempat Lahir',
                'Tanggal Lahir',
                'Jenis Kelamin',
                'Sekolah Asal',
                'Nama Orang Tua/Wali',
                'WhatsApp',
                'Email',
                'Pekerjaan Orang Tua/Wali',
                'Alamat',
                'Status',
                'Tanggal Pendaftaran',
            ]);

            foreach (Registrasi::query()->orderBy('id')->cursor() as $registrasi) {
                fputcsv($output, [
                    $registrasi->id,
                    $registrasi->nama_lengkap,
                    $registrasi->nisn,
                    $registrasi->tempat_lahir,
                    $registrasi->tanggal_lahir,
                    $registrasi->jenis_kelamin,
                    $registrasi->sekolah_asal,
                    $registrasi->nama_ortu,
                    $registrasi->whatsapp,
                    $registrasi->email,
                    $registrasi->pekerjaan_ortu,
                    $registrasi->alamat,
                    $registrasi->status,
                    $registrasi->created_at,
                ]);
            }

            fclose($output);
        }, 'data-pendaftaran-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function updateRegistration(Request $request, Registrasi $registrasi): RedirectResponse
    {
        $user = User::where('nisn', $registrasi->nisn)->first();

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nisn' => [
                'required',
                'string',
                'max:255',
                Rule::unique('registrasis', 'nisn')->ignore($registrasi->id),
                Rule::unique('users', 'nisn')->ignore($user?->id),
            ],
            'tempat_lahir' => ['required', 'string', 'max:255'],
            'tanggal_lahir' => ['required', 'date'],
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'sekolah_asal' => ['required', 'string', 'max:255'],
            'nama_ortu' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:255'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('registrasis', 'email')->ignore($registrasi->id),
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'pekerjaan_ortu' => ['nullable', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'status' => ['required', Rule::in(['Pending', 'Diterima', 'Ditolak'])],
        ]);

        DB::transaction(function () use ($registrasi, $user, $validated) {
            $registrasi->fill($validated);
            $registrasi->status = $validated['status'];
            $registrasi->save();

            if ($user) {
                $user->name = $validated['nama_lengkap'];
                $user->nisn = $validated['nisn'];
                if ($validated['email'] !== null && $user->email !== $validated['email']) {
                    $user->email = $validated['email'];
                    $user->email_verified_at = null;
                }
                $user->save();
            }
        });

        return redirect()->to(route('admin.dashboard').'#pendaftaran')
            ->with('status-updated', 'Data pendaftar '.$registrasi->nama_lengkap.' berhasil diperbarui.');
    }

    public function deleteRegistration(Registrasi $registrasi): RedirectResponse
    {
        $name = $registrasi->nama_lengkap;
        $registrasi->delete();

        return redirect()->to(route('admin.dashboard').'#pendaftaran')
            ->with('status-updated', 'Data pendaftar '.$name.' berhasil dihapus.');
    }

    public function index()
    {
        $totalPendaftar = Registrasi::count();
        $lulusSeleksi = Registrasi::where('status', 'Diterima')->count();
        $pending = Registrasi::where('status', 'Pending')->count();
        $gagalSeleksi = Registrasi::where('status', 'Ditolak')->count();
        $totalBerita = Berita::count();

        $dataPPDB = Registrasi::latest()->get();
        $dataBerita = Berita::with('fotos')->latest()->get();
        $dataBiaya = Biaya::orderBy('id')->get();
        $promoBanner = PromoBanner::first();
        $dataTenagaPendidik = TenagaPendidik::orderBy('id')->get();
        $dataEkstrakurikuler = Ekstrakurikuler::orderBy('id')->get();

        return view('admin', compact(
            'totalPendaftar',
            'lulusSeleksi',
            'pending',
            'gagalSeleksi',
            'totalBerita',
            'dataPPDB',
            'dataBerita',
            'dataBiaya',
            'promoBanner',
            'dataTenagaPendidik',
            'dataEkstrakurikuler'
        ));
    }
}
