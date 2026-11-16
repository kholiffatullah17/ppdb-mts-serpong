<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class AdminBeritaController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('berita', [
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:255'],
            'konten' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $this->storeImage($request);
        }

        Berita::create($validated);

        return redirect()->to(route('admin.dashboard').'#berita')
            ->with('berita-status', 'Berita berhasil ditambahkan.');
    }

    public function update(Request $request, Berita $berita): RedirectResponse
    {
        $validated = $request->validateWithBag('berita', [
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:255'],
            'konten' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'max:2048'],
        ]);

        $oldImage = $berita->gambar;
        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $this->storeImage($request);
        }

        $berita->update($validated);

        if (isset($validated['gambar']) && $oldImage) {
            $this->deleteImage($oldImage);
        }

        return redirect()->to(route('admin.dashboard').'#berita')
            ->with('berita-status', 'Berita berhasil diperbarui.');
    }

    public function destroy(Berita $berita): RedirectResponse
    {
        $image = $berita->gambar;
        $berita->delete();

        if ($image) {
            $this->deleteImage($image);
        }

        return redirect()->to(route('admin.dashboard').'#berita')
            ->with('berita-status', 'Berita berhasil dihapus.');
    }

    private function storeImage(Request $request): string
    {
        $path = $request->file('gambar')->store('berita', 'public');

        if ($path === false) {
            throw new RuntimeException('Gambar berita gagal disimpan.');
        }

        return $path;
    }

    private function deleteImage(string $path): void
    {
        if (! Storage::disk('public')->delete($path)) {
            throw new RuntimeException('Gambar berita gagal dihapus dari penyimpanan.');
        }
    }
}
