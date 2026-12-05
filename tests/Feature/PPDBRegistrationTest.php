<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\Registrasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PPDBRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_page_displays_password_fields(): void
    {
        $this->get('/registrasi')
            ->assertOk()
            ->assertSee('name="password"', false)
            ->assertSee('name="password_confirmation"', false)
            ->assertSee('Masuk ke Akun PPDB')
            ->assertSee('name="nisn"', false);
    }

    public function test_registration_creates_a_login_account_with_a_hashed_password(): void
    {
        $response = $this->from('/registrasi')->post('/registrasi', [
            'nama_lengkap' => 'Calon Siswa',
            'nisn' => '1234567890',
            'tempat_lahir' => 'Serpong',
            'tanggal_lahir' => '2012-01-15',
            'jenis_kelamin' => 'Laki-laki',
            'sekolah_asal' => 'SD Negeri Serpong',
            'nama_ortu' => 'Orang Tua',
            'whatsapp' => '081234567890',
            'email' => 'siswa@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'pekerjaan_ortu' => 'Wiraswasta',
            'alamat' => 'Serpong',
        ]);

        $response->assertRedirect(route('home'))->assertSessionHas('success');
        $this->get(route('home'))->assertSee('Pendaftaran berhasil dikirim.');

        $user = User::where('email', 'siswa@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('password123', $user->password));
        $this->assertFalse($user->is_admin);
        $this->assertSame('1234567890', $user->nisn);
        $this->assertDatabaseHas('registrasis', [
            'nisn' => '1234567890',
            'email' => 'siswa@example.com',
        ]);
        $this->assertArrayNotHasKey('password', Registrasi::where('nisn', '1234567890')->firstOrFail()->getAttributes());

        $this->post('/login', [
            'nisn' => $user->nisn,
            'password' => 'password123',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
        $this->get('/admin/dashboard')->assertForbidden();
    }

    public function test_home_page_shows_logout_for_authenticated_users(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('Keluar');

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_user_with_admin_flag_sees_dashboard_link_in_sidebar(): void
    {
        $admin = User::factory()->create([
            'nisn' => '1234567890',
            'is_admin' => true,
        ]);

        $this->actingAs($admin)
            ->get('/')
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee(route('admin.dashboard'));

        $this->get('/admin/dashboard')->assertOk();
    }

    public function test_legacy_admin_nisn_does_not_grant_access_when_admin_flag_is_false(): void
    {
        $user = User::factory()->create([
            'nisn' => '241011402461',
            'is_admin' => false,
        ]);

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertDontSee('Dashboard Admin');

        $this->get('/admin/dashboard')->assertForbidden();
    }

    public function test_login_redirects_admin_account_to_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'nisn' => '1234567890',
            'is_admin' => true,
        ]);

        $this->post('/login', [
            'nisn' => $admin->nisn,
            'password' => 'password',
        ])->assertRedirect('/admin/dashboard');
    }

    public function test_registration_can_use_previously_reserved_nisn_without_granting_admin_access(): void
    {
        $this->from('/registrasi')->post('/registrasi', [
            'nama_lengkap' => 'Calon Siswa',
            'nisn' => '241011402461',
            'tempat_lahir' => 'Serpong',
            'tanggal_lahir' => '2012-01-15',
            'jenis_kelamin' => 'Laki-laki',
            'sekolah_asal' => 'SD Negeri Serpong',
            'nama_ortu' => 'Orang Tua',
            'whatsapp' => '081234567890',
            'email' => 'siswa@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'alamat' => 'Serpong',
        ])->assertRedirect(route('home'))->assertSessionHas('success');

        $user = User::where('email', 'siswa@example.com')->firstOrFail();
        $this->assertFalse($user->is_admin);
        $this->assertDatabaseHas('registrasis', ['nisn' => '241011402461']);
    }

    public function test_admin_dashboard_uses_database_data_and_laravel_navigation(): void
    {
        User::factory()->create(['nisn' => '241011402461', 'is_admin' => true]);

        Registrasi::create([
            'nama_lengkap' => 'Siswa Diterima',
            'nisn' => '1234567890',
            'tempat_lahir' => 'Serpong',
            'tanggal_lahir' => '2012-01-15',
            'jenis_kelamin' => 'Laki-laki',
            'sekolah_asal' => 'SD Negeri Serpong',
            'nama_ortu' => 'Orang Tua',
            'whatsapp' => '081234567890',
            'alamat' => 'Serpong',
            'status' => 'Diterima',
        ]);
        Registrasi::create([
            'nama_lengkap' => 'Siswa Pending',
            'nisn' => '1234567891',
            'tempat_lahir' => 'Serpong',
            'tanggal_lahir' => '2012-01-15',
            'jenis_kelamin' => 'Perempuan',
            'sekolah_asal' => 'SD Negeri Serpong',
            'nama_ortu' => 'Orang Tua',
            'whatsapp' => '081234567890',
            'alamat' => 'Serpong',
            'status' => 'Pending',
        ]);
        Berita::create([
            'judul' => 'Kegiatan Madrasah',
            'kategori' => 'Kegiatan',
            'konten' => 'Informasi kegiatan madrasah.',
        ]);

        $this->actingAs(User::where('nisn', '241011402461')->firstOrFail())
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Siswa Diterima')
            ->assertSee('Siswa Pending')
            ->assertSee('Kegiatan Madrasah')
            ->assertSee('>2</h3>', false)
            ->assertSee('>1</h3>', false)
            ->assertSee(route('home'))
            ->assertSee(route('logout'));
    }
}
