<?php

namespace Tests\Feature;

use App\Models\Registrasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserProfilePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_open_the_profile_modal_from_the_home_sidebar(): void
    {
        $user = User::factory()->create([
            'name' => 'Pengguna PPDB',
            'email' => 'pengguna@example.com',
            'nisn' => '1234567890',
        ]);
        $this->createRegistrationFor($user);

        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('href="#profileModal"', false)
            ->assertSeeText('Profil Saya')
            ->assertSee('value="pengguna@example.com"', false)
            ->assertSeeText('Tempat lahir')
            ->assertSee('value="SD Negeri Serpong"', false)
            ->assertSeeText('Status pendaftaran');
    }

    public function test_profile_update_saves_account_and_registration_data(): void
    {
        $user = User::factory()->create([
            'name' => 'Pengguna PPDB',
            'email' => 'pengguna@example.com',
            'nisn' => '1234567890',
        ]);
        $this->createRegistrationFor($user);

        $this->actingAs($user)
            ->patch(route('user.profile.update'), [
                'name' => 'Nama Diperbarui',
                'email' => 'baru@example.com',
                'nisn' => '9876543210',
                'tempat_lahir' => 'Tangerang',
                'tanggal_lahir' => '2012-02-20',
                'jenis_kelamin' => 'Perempuan',
                'sekolah_asal' => 'SD Negeri Baru',
                'nama_ortu' => 'Orang Tua Baru',
                'whatsapp' => '081111111111',
                'pekerjaan_ortu' => 'Guru',
                'alamat' => 'Alamat Baru',
            ])
            ->assertRedirect(route('home'))
            ->assertSessionHas('status', 'profile-updated');

        $user->refresh();
        $registration = Registrasi::where('nisn', $user->nisn)->firstOrFail();

        $this->assertSame('Nama Diperbarui', $user->name);
        $this->assertSame('baru@example.com', $user->email);
        $this->assertSame('9876543210', $user->nisn);
        $this->assertSame('Nama Diperbarui', $registration->nama_lengkap);
        $this->assertSame('baru@example.com', $registration->email);
        $this->assertSame('9876543210', $registration->nisn);
        $this->assertSame('Tangerang', $registration->tempat_lahir);
        $this->assertSame('SD Negeri Baru', $registration->sekolah_asal);
        $this->assertSame('Alamat Baru', $registration->alamat);
    }

    public function test_user_without_a_registration_record_can_update_basic_account_data(): void
    {
        $user = User::factory()->create([
            'name' => 'Pengguna Lama',
            'email' => 'lama@example.com',
            'nisn' => null,
        ]);

        $this->actingAs($user)
            ->patch(route('user.profile.update'), [
                'name' => 'Pengguna Baru',
                'email' => 'baru@example.com',
            ])
            ->assertRedirect(route('home'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Pengguna Baru',
            'email' => 'baru@example.com',
        ]);
    }

    public function test_profile_update_rejects_an_invalid_gender(): void
    {
        $user = User::factory()->create([
            'nisn' => '1234567890',
        ]);
        $this->createRegistrationFor($user);

        $this->actingAs($user)
            ->from(route('home'))
            ->patch(route('user.profile.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'tempat_lahir' => 'Serpong',
                'tanggal_lahir' => '2012-02-20',
                'jenis_kelamin' => 'Tidak diketahui',
                'sekolah_asal' => 'SD Negeri Serpong',
                'nama_ortu' => 'Orang Tua',
                'whatsapp' => '081234567890',
                'pekerjaan_ortu' => null,
                'alamat' => 'Serpong',
            ])
            ->assertRedirect(route('home'))
            ->assertSessionHasErrorsIn('profile', 'jenis_kelamin');

        $this->assertDatabaseHas('registrasis', [
            'nisn' => $user->nisn,
            'jenis_kelamin' => 'Laki-laki',
        ]);
    }

    public function test_guest_cannot_update_a_profile(): void
    {
        $this->patch(route('user.profile.update'))
            ->assertRedirect(route('login'));
    }

    private function createRegistrationFor(User $user): void
    {
        Registrasi::create([
            'nama_lengkap' => $user->name,
            'nisn' => $user->nisn,
            'tempat_lahir' => 'Serpong',
            'tanggal_lahir' => '2012-01-15',
            'jenis_kelamin' => 'Laki-laki',
            'sekolah_asal' => 'SD Negeri Serpong',
            'nama_ortu' => 'Orang Tua',
            'whatsapp' => '081234567890',
            'email' => $user->email,
            'pekerjaan_ortu' => null,
            'alamat' => 'Serpong',
        ]);
    }
}
