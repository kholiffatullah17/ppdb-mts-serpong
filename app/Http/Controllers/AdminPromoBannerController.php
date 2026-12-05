<?php

namespace App\Http\Controllers;

use App\Models\PromoBanner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class AdminPromoBannerController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        if (PromoBanner::query()->exists()) {
            return redirect()->to(route('admin.dashboard').'#promo-banner')
                ->withErrors(['gambar' => 'Banner sudah tersedia. Silakan perbarui banner yang ada.'], 'promoBanner');
        }

        $validated = $request->validateWithBag('promoBanner', [
            'gambar' => ['required', 'image', 'max:5120'],
            'alt_text' => ['required', 'string', 'max:255'],
        ]);
        $validated['gambar'] = $this->storeImage($request);

        PromoBanner::create($validated);

        return redirect()->to(route('admin.dashboard').'#promo-banner')
            ->with('promo-banner-status', 'Popup banner berhasil ditambahkan.');
    }

    public function update(Request $request, PromoBanner $promoBanner): RedirectResponse
    {
        $validated = $request->validateWithBag('promoBanner', [
            'gambar' => ['nullable', 'image', 'max:5120'],
            'alt_text' => ['required', 'string', 'max:255'],
        ]);

        $oldImage = $promoBanner->gambar;
        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $this->storeImage($request);
        }

        $promoBanner->update($validated);

        if (isset($validated['gambar'])) {
            $this->deleteStoredImage($oldImage);
        }

        return redirect()->to(route('admin.dashboard').'#promo-banner')
            ->with('promo-banner-status', 'Popup banner berhasil diperbarui.');
    }

    public function destroy(PromoBanner $promoBanner): RedirectResponse
    {
        $image = $promoBanner->gambar;
        $promoBanner->delete();
        $this->deleteStoredImage($image);

        return redirect()->to(route('admin.dashboard').'#promo-banner')
            ->with('promo-banner-status', 'Popup banner berhasil dihapus.');
    }

    private function storeImage(Request $request): string
    {
        $path = $request->file('gambar')->store('promo-banners', 'public');

        if ($path === false) {
            throw new RuntimeException('Gambar popup banner gagal disimpan.');
        }

        return $path;
    }

    private function deleteStoredImage(string $path): void
    {
        if (str_starts_with($path, 'promo-banners/') && ! Storage::disk('public')->delete($path)) {
            throw new RuntimeException('Gambar popup banner gagal dihapus dari penyimpanan.');
        }
    }
}
