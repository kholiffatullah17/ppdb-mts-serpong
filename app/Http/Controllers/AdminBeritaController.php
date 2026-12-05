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
            'fotos' => ['nullable', 'array'],
            'fotos.*' => ['image', 'max:2048'],
        ]);
        $fotos = $validated['fotos'] ?? [];
        unset($validated['fotos']);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $this->storeImage($request);
        }

        $berita = Berita::create($validated);
        $this->storePhotos($berita, $fotos);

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
            'fotos' => ['nullable', 'array'],
            'fotos.*' => ['image', 'max:2048'],
            'hapus_foto' => ['nullable', 'array'],
            'hapus_foto.*' => ['integer', 'distinct'],
        ]);
        $fotos = $validated['fotos'] ?? [];
        $hapusFoto = $validated['hapus_foto'] ?? [];
        unset($validated['fotos'], $validated['hapus_foto']);

        $oldImage = $berita->gambar;
        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $this->storeImage($request);
        }

        $berita->update($validated);

        if (isset($validated['gambar']) && $oldImage) {
            $this->deleteImage($oldImage);
        }

        foreach ($berita->fotos()->whereIn('id', $hapusFoto)->get() as $foto) {
            $this->deleteImage($foto->path);
            $foto->delete();
        }

        $this->storePhotos($berita, $fotos);

        return redirect()->to(route('admin.dashboard').'#berita')
            ->with('berita-status', 'Berita berhasil diperbarui.');
    }

    public function destroy(Berita $berita): RedirectResponse
    {
        $image = $berita->gambar;
        $fotos = $berita->fotos;
        $berita->delete();

        if ($image) {
            $this->deleteImage($image);
        }

        foreach ($fotos as $foto) {
            $this->deleteImage($foto->path);
        }

        return redirect()->to(route('admin.dashboard').'#berita')
            ->with('berita-status', 'Berita berhasil dihapus.');
    }

    private function storePhotos(Berita $berita, array $files): void
    {
        foreach ($files as $file) {
            $path = $file->store('berita/gallery', 'public');

            if ($path === false) {
                throw new RuntimeException('Foto galeri berita gagal disimpan.');
            }

            $berita->fotos()->create(['path' => $path]);
        }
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
