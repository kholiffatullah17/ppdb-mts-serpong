<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Registrasi;
use App\Models\TenagaPendidik;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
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
        $dataBerita = Berita::latest()->get();
        $dataTenagaPendidik = TenagaPendidik::orderBy('id')->get();

        return view('admin', compact(
            'totalPendaftar',
            'lulusSeleksi',
            'pending',
            'gagalSeleksi',
            'totalBerita',
            'dataPPDB',
            'dataBerita',
            'dataTenagaPendidik'
        ));
    }
}
