<?php

namespace App\Http\Controllers;

use App\Models\TenagaPendidik;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class AdminTenagaPendidikController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('tenagaPendidik', [
            'nama' => ['required', 'string', 'max:255'],
            'jabatan' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $this->storePhoto($request);
        }

        TenagaPendidik::create($validated);

        return redirect()->to(route('admin.dashboard').'#tenaga-pendidik')
            ->with('tenaga-pendidik-status', 'Data tenaga pendidik berhasil ditambahkan.');
    }

    public function update(Request $request, TenagaPendidik $tenagaPendidik): RedirectResponse
    {
        $validated = $request->validateWithBag('tenagaPendidik', [
            'nama' => ['required', 'string', 'max:255'],
            'jabatan' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ]);

        $oldPhoto = $tenagaPendidik->foto;
        if ($request->hasFile('foto')) {
            $validated['foto'] = $this->storePhoto($request);
        }

        $tenagaPendidik->update($validated);

        if (isset($validated['foto']) && $oldPhoto) {
            $this->deletePhoto($oldPhoto);
        }

        return redirect()->to(route('admin.dashboard').'#tenaga-pendidik')
            ->with('tenaga-pendidik-status', 'Data tenaga pendidik berhasil diperbarui.');
    }

    public function destroy(TenagaPendidik $tenagaPendidik): RedirectResponse
    {
        $photo = $tenagaPendidik->foto;
        $tenagaPendidik->delete();

        if ($photo) {
            $this->deletePhoto($photo);
        }

        return redirect()->to(route('admin.dashboard').'#tenaga-pendidik')
            ->with('tenaga-pendidik-status', 'Data tenaga pendidik berhasil dihapus.');
    }

    private function storePhoto(Request $request): string
    {
        $path = $request->file('foto')->store('tenaga-pendidik', 'public');

        if ($path === false) {
            throw new RuntimeException('Foto tenaga pendidik gagal disimpan.');
        }

        return $path;
    }

    private function deletePhoto(string $path): void
    {
        if (! Storage::disk('public')->delete($path)) {
            throw new RuntimeException('Foto tenaga pendidik gagal dihapus dari penyimpanan.');
        }
    }
}
