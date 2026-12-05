<?php

namespace Tests\Feature;

use App\Models\PromoBanner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPromoBannerManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_the_popup_banner(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);
        $legacyBanner = PromoBanner::firstOrFail();
        $legacyBanner->delete();

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('id="promoModal"', false);

        $this->actingAs($admin)
            ->post(route('admin.promo-banner.store'), [
                'gambar' => UploadedFile::fake()->create('promo.jpg', 10, 'image/jpeg'),
                'alt_text' => 'Banner PPDB Baru',
            ])
            ->assertRedirect(route('admin.dashboard').'#promo-banner')
            ->assertSessionHas('promo-banner-status', 'Popup banner berhasil ditambahkan.');

        $banner = PromoBanner::firstOrFail();
        $originalImage = $banner->gambar;
        Storage::disk('public')->assertExists($originalImage);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('Kelola Popup Banner')
            ->assertSee('alt="Banner PPDB Baru"', false);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('id="promoModal"', false)
            ->assertSee('alt="Banner PPDB Baru"', false);

        $this->actingAs($admin)
            ->patch(route('admin.promo-banner.update', $banner), [
                'gambar' => UploadedFile::fake()->create('promo-baru.jpg', 10, 'image/jpeg'),
                'alt_text' => 'Banner PPDB Diperbarui',
            ])
            ->assertRedirect(route('admin.dashboard').'#promo-banner')
            ->assertSessionHas('promo-banner-status', 'Popup banner berhasil diperbarui.');

        $banner->refresh();
        $this->assertSame('Banner PPDB Diperbarui', $banner->alt_text);
        Storage::disk('public')->assertMissing($originalImage);
        Storage::disk('public')->assertExists($banner->gambar);

        $this->actingAs($admin)
            ->delete(route('admin.promo-banner.delete', $banner))
            ->assertRedirect(route('admin.dashboard').'#promo-banner')
            ->assertSessionHas('promo-banner-status', 'Popup banner berhasil dihapus.');

        Storage::disk('public')->assertMissing($banner->gambar);
        $this->assertDatabaseMissing('promo_banners', ['id' => $banner->id]);
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('id="promoModal"', false);
    }

    public function test_non_admin_cannot_manage_the_popup_banner(): void
    {
        $user = User::factory()->create();
        $banner = PromoBanner::firstOrFail();

        $this->actingAs($user)
            ->post(route('admin.promo-banner.store'), [
                'gambar' => UploadedFile::fake()->create('promo.jpg', 10, 'image/jpeg'),
                'alt_text' => 'Banner',
            ])
            ->assertForbidden();

        $this->actingAs($user)
            ->patch(route('admin.promo-banner.update', $banner), [
                'alt_text' => 'Banner Diperbarui',
            ])
            ->assertForbidden();

        $this->actingAs($user)
            ->delete(route('admin.promo-banner.delete', $banner))
            ->assertForbidden();

        $this->assertDatabaseHas('promo_banners', ['id' => $banner->id]);
    }
}
