<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBeritaManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_news_with_optional_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), [
                'judul' => 'Kegiatan Madrasah',
                'kategori' => 'Kegiatan',
                'konten' => 'Konten berita awal.',
                'gambar' => UploadedFile::fake()->create('berita.jpg', 10, 'image/jpeg'),
                'fotos' => [
                    UploadedFile::fake()->create('galeri-1.jpg', 10, 'image/jpeg'),
                    UploadedFile::fake()->create('galeri-2.jpg', 10, 'image/jpeg'),
                ],
            ])
            ->assertRedirect(route('admin.dashboard').'#berita')
            ->assertSessionHas('berita-status', 'Berita berhasil ditambahkan.');

        $berita = Berita::firstOrFail();
        $oldImage = $berita->gambar;
        Storage::disk('public')->assertExists($oldImage);
        $this->assertCount(2, $berita->fotos);
        foreach ($berita->fotos as $foto) {
            Storage::disk('public')->assertExists($foto->path);
        }

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('Kegiatan Madrasah')
            ->assertSee('id="createBeritaButton"', false)
            ->assertSee('class="btn btn-sm btn-outline-primary js-edit-berita"', false)
            ->assertSee('js-delete-berita-form', false)
            ->assertSee('id="beritaKonten"', false)
            ->assertSee('name="gambar" type="file"', false)
            ->assertSee('name="fotos[]" type="file"', false)
            ->assertSee('summernote-bs5.min.js', false);

        $this->actingAs($admin)
            ->get(route('home'))
            ->assertOk()
            ->assertSeeText('Kegiatan Madrasah')
            ->assertSeeText('Konten berita awal.')
            ->assertSee(route('berita.show', $berita), false);

        $this->get(route('berita.show', $berita))
            ->assertOk()
            ->assertSeeText('Kegiatan Madrasah')
            ->assertSeeText('Konten berita awal.')
            ->assertSeeText('Galeri Foto')
            ->assertSee($berita->fotos->first()->path, false);

        $this->actingAs($admin)
            ->patch(route('admin.berita.update', $berita), [
                'judul' => 'Kegiatan Tanpa Ganti Gambar',
                'kategori' => 'Kegiatan',
                'konten' => 'Gambar lama harus tetap ada.',
            ])
            ->assertRedirect(route('admin.dashboard').'#berita');

        $berita->refresh();
        $this->assertSame($oldImage, $berita->gambar);
        Storage::disk('public')->assertExists($oldImage);
        $this->assertCount(2, $berita->fotos);

        $removedPhoto = $berita->fotos->first();
        $removedPhotoPath = $removedPhoto->path;
        $this->actingAs($admin)
            ->patch(route('admin.berita.update', $berita), [
                'judul' => 'Kegiatan Diperbarui',
                'kategori' => 'Pengumuman',
                'konten' => 'Konten berita terbaru.',
                'gambar' => UploadedFile::fake()->create('berita-baru.jpg', 10, 'image/jpeg'),
                'fotos' => [UploadedFile::fake()->create('galeri-3.jpg', 10, 'image/jpeg')],
                'hapus_foto' => [$removedPhoto->id],
            ])
            ->assertRedirect(route('admin.dashboard').'#berita')
            ->assertSessionHas('berita-status', 'Berita berhasil diperbarui.');

        $berita->refresh();
        $this->assertSame('Kegiatan Diperbarui', $berita->judul);
        $this->assertSame('Pengumuman', $berita->kategori);
        $this->assertSame('Konten berita terbaru.', $berita->konten);
        $this->assertNotSame($oldImage, $berita->gambar);
        $this->assertCount(2, $berita->fotos);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($berita->gambar);
        Storage::disk('public')->assertMissing($removedPhotoPath);
        $this->assertDatabaseMissing('berita_fotos', ['id' => $removedPhoto->id]);
        foreach ($berita->fotos as $foto) {
            Storage::disk('public')->assertExists($foto->path);
        }

        $this->actingAs($admin)
            ->delete(route('admin.berita.delete', $berita))
            ->assertRedirect(route('admin.dashboard').'#berita')
            ->assertSessionHas('berita-status', 'Berita berhasil dihapus.');

        $this->assertDatabaseMissing('beritas', ['id' => $berita->id]);
        Storage::disk('public')->assertMissing($berita->gambar);
        foreach ($berita->fotos as $foto) {
            Storage::disk('public')->assertMissing($foto->path);
        }
    }

    public function test_non_admin_cannot_manage_news(): void
    {
        $user = User::factory()->create();
        $berita = Berita::create([
            'judul' => 'Berita',
            'kategori' => 'Kegiatan',
            'konten' => 'Konten',
        ]);

        $this->actingAs($user)
            ->post(route('admin.berita.store'), [
                'judul' => 'Berita Baru',
                'kategori' => 'Pengumuman',
                'konten' => 'Konten baru',
            ])
            ->assertForbidden();

        $this->actingAs($user)
            ->patch(route('admin.berita.update', $berita), [
                'judul' => 'Berita Diperbarui',
                'kategori' => 'Kegiatan',
                'konten' => 'Konten',
            ])
            ->assertForbidden();

        $this->actingAs($user)
            ->delete(route('admin.berita.delete', $berita))
            ->assertForbidden();

        $this->assertDatabaseHas('beritas', ['id' => $berita->id, 'judul' => 'Berita']);
    }

    public function test_invalid_news_input_does_not_create_a_record(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->from(route('admin.dashboard'))
            ->post(route('admin.berita.store'), [
                'judul' => '',
                'kategori' => 'Kegiatan',
                'konten' => 'Konten',
            ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHasErrorsIn('berita', 'judul');

        $this->assertDatabaseCount('beritas', 0);
    }

    public function test_public_blog_displays_formatted_content_as_safe_text(): void
    {
        $berita = Berita::create([
            'judul' => 'Blog Dinamis',
            'kategori' => 'Kegiatan',
            'konten' => '<h1>Judul dalam artikel</h1><h3>Subjudul</h3><p>Isi <strong>artikel</strong> <em>miring</em></p><script>alert("xss")</script>',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeText('Blog Dinamis')
            ->assertSeeText('Isi artikel')
            ->assertDontSee('<strong>', false)
            ->assertDontSee('<script>alert', false)
            ->assertDontSee('Peringatan Hari Besar Islam di MTs Serpong Berjalan Khidmat');

        $this->get(route('berita.show', $berita))
            ->assertOk()
            ->assertSee('<h1>Judul dalam artikel</h1>', false)
            ->assertSee('<h3>Subjudul</h3>', false)
            ->assertSee('<strong>artikel</strong>', false)
            ->assertSee('<em>miring</em>', false)
            ->assertDontSee('<script>', false);
    }
}
