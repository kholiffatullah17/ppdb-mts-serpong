<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSeoMetadataTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_content_pages_have_indexable_seo_metadata(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<title>MTs Serpong | Madrasah Tsanawiyah dan PPDB</title>', false)
            ->assertSee('name="robots" content="index,follow,max-image-preview:large"', false)
            ->assertSee('rel="canonical" href="'.route('home').'"', false)
            ->assertSee('"@type":"School"', false);

        $this->get(route('registrasi.index'))
            ->assertOk()
            ->assertSee('<title>Pendaftaran PPDB Online MTs Serpong</title>', false)
            ->assertSee('name="robots" content="index,follow,max-image-preview:large"', false)
            ->assertSee('rel="canonical" href="'.route('registrasi.index').'"', false);

        $berita = Berita::create([
            'judul' => 'Kegiatan Belajar MTs Serpong',
            'kategori' => 'Kegiatan',
            'konten' => 'Informasi kegiatan belajar terbaru di MTs Serpong.',
        ]);

        $this->get(route('berita.show', $berita))
            ->assertOk()
            ->assertSee('<title>Kegiatan Belajar MTs Serpong | Berita MTs Serpong</title>', false)
            ->assertSee('property="og:type" content="article"', false)
            ->assertSee('"@type":"NewsArticle"', false)
            ->assertSee('rel="canonical" href="'.route('berita.show', $berita).'"', false);
    }

    public function test_sitemap_and_robots_expose_public_pages_and_exclude_admin(): void
    {
        $berita = Berita::create([
            'judul' => 'Informasi PPDB',
            'kategori' => 'Pengumuman',
            'konten' => 'Informasi pendaftaran.',
        ]);

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee(route('home'), false)
            ->assertSee(route('registrasi.index'), false)
            ->assertSee(route('berita.show', $berita), false);

        $this->get(route('robots'))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSeeText('Disallow: /admin')
            ->assertSeeText(route('sitemap'));
    }

    public function test_admin_and_auth_pages_are_not_indexed(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('name="robots" content="noindex,follow"', false);

        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('name="robots" content="noindex,nofollow,noarchive"', false);
    }
}
