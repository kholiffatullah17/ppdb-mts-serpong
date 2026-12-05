<?php

namespace Tests\Feature;

use App\Models\Registrasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRegistrationManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_failure_stat_and_editable_registration_detail(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->createRegistration(['status' => 'Ditolak']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('gagalSeleksi', 1)
            ->assertSee(route('admin.registrasi.export'))
            ->assertSeeText('Gagal Seleksi')
            ->assertSee('data-registration-id=', false)
            ->assertSee('modal-dialog-scrollable', false)
            ->assertSee('class="btn btn-sm btn-primary js-open-registration"', false)
            ->assertSee('class="btn btn-sm btn-danger"', false)
            ->assertSee('id="registrationStatus" name="status" class="form-select"', false)
            ->assertSeeText('Alamat')
            ->assertSee('id="submitRegistration"', false)
            ->assertSeeText('Submit Perubahan')
            ->assertSee('Data pendaftaran yang dihapus tidak dapat dikembalikan.', false)
            ->assertDontSee('js-registration-status');
    }

    public function test_admin_can_export_registration_data_as_csv(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->createRegistration([
            'nama_lengkap' => 'Calon Siswa',
            'alamat' => 'Jalan Serpong, Tangerang',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.registrasi.export'));

        $response->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8')
            ->assertHeader('content-disposition');

        $csv = $response->streamedContent();
        $rows = array_map('str_getcsv', explode("\n", ltrim($csv, "\xEF\xBB\xBF")));

        $this->assertSame('Nama Lengkap', $rows[0][1]);
        $this->assertSame('NISN', $rows[0][2]);
        $this->assertSame('Calon Siswa', $rows[1][1]);
        $this->assertSame('1234567890', $rows[1][2]);
        $this->assertSame('Jalan Serpong, Tangerang', $rows[1][11]);
    }

    public function test_non_admin_cannot_export_registration_data(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.registrasi.export'))
            ->assertForbidden();
    }

    public function test_admin_can_update_all_registration_details_and_status(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $registration = $this->createRegistration();
        $user = User::factory()->create([
            'name' => $registration->nama_lengkap,
            'email' => $registration->email,
            'nisn' => $registration->nisn,
            'email_verified_at' => now(),
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.registrasi.update', $registration), [
                'nama_lengkap' => 'Nama Baru',
                'nisn' => '9876543210',
                'tempat_lahir' => 'Tangerang',
                'tanggal_lahir' => '2012-02-20',
                'jenis_kelamin' => 'Perempuan',
                'sekolah_asal' => 'SD Baru',
                'nama_ortu' => 'Orang Tua Baru',
                'whatsapp' => '081111111111',
                'email' => 'baru@example.com',
                'pekerjaan_ortu' => 'Guru',
                'alamat' => 'Alamat Baru',
                'status' => 'Diterima',
            ])
            ->assertRedirect(route('admin.dashboard').'#pendaftaran')
            ->assertSessionHas('status-updated');

        $this->assertDatabaseHas('registrasis', [
            'id' => $registration->id,
            'nama_lengkap' => 'Nama Baru',
            'nisn' => '9876543210',
            'tempat_lahir' => 'Tangerang',
            'tanggal_lahir' => '2012-02-20',
            'jenis_kelamin' => 'Perempuan',
            'sekolah_asal' => 'SD Baru',
            'nama_ortu' => 'Orang Tua Baru',
            'whatsapp' => '081111111111',
            'email' => 'baru@example.com',
            'pekerjaan_ortu' => 'Guru',
            'alamat' => 'Alamat Baru',
            'status' => 'Diterima',
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Baru',
            'nisn' => '9876543210',
            'email' => 'baru@example.com',
            'email_verified_at' => null,
        ]);
    }

    public function test_non_admin_cannot_update_registration_details(): void
    {
        $user = User::factory()->create();
        $registration = $this->createRegistration();

        $this->actingAs($user)
            ->patch(route('admin.registrasi.update', $registration), $this->validUpdateData())
            ->assertForbidden();

        $this->assertDatabaseHas('registrasis', [
            'id' => $registration->id,
            'status' => 'Pending',
        ]);
    }

    public function test_invalid_registration_update_does_not_change_data(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $registration = $this->createRegistration();
        $data = $this->validUpdateData();
        $data['status'] = 'Lulus Seleksi';

        $this->actingAs($admin)
            ->from(route('admin.dashboard'))
            ->patch(route('admin.registrasi.update', $registration), $data)
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('registrasis', [
            'id' => $registration->id,
            'status' => 'Pending',
        ]);
    }

    public function test_admin_can_delete_registration_without_deleting_the_user_account(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $registration = $this->createRegistration();
        $user = User::factory()->create([
            'name' => $registration->nama_lengkap,
            'email' => $registration->email,
            'nisn' => $registration->nisn,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.registrasi.delete', $registration))
            ->assertRedirect(route('admin.dashboard').'#pendaftaran')
            ->assertSessionHas('status-updated', 'Data pendaftar Calon Siswa berhasil dihapus.');

        $this->assertDatabaseMissing('registrasis', ['id' => $registration->id]);
        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    public function test_non_admin_cannot_delete_registration(): void
    {
        $user = User::factory()->create();
        $registration = $this->createRegistration();

        $this->actingAs($user)
            ->delete(route('admin.registrasi.delete', $registration))
            ->assertForbidden();

        $this->assertDatabaseHas('registrasis', ['id' => $registration->id]);
    }

    private function createRegistration(array $attributes = []): Registrasi
    {
        return Registrasi::create(array_merge([
            'nama_lengkap' => 'Calon Siswa',
            'nisn' => '1234567890',
            'tempat_lahir' => 'Serpong',
            'tanggal_lahir' => '2012-01-15',
            'jenis_kelamin' => 'Laki-laki',
            'sekolah_asal' => 'SD Negeri Serpong',
            'nama_ortu' => 'Orang Tua',
            'whatsapp' => '081234567890',
            'email' => 'calon@example.com',
            'alamat' => 'Serpong',
        ], $attributes));
    }

    private function validUpdateData(): array
    {
        return [
            'nama_lengkap' => 'Calon Siswa',
            'nisn' => '1234567890',
            'tempat_lahir' => 'Serpong',
            'tanggal_lahir' => '2012-01-15',
            'jenis_kelamin' => 'Laki-laki',
            'sekolah_asal' => 'SD Negeri Serpong',
            'nama_ortu' => 'Orang Tua',
            'whatsapp' => '081234567890',
            'email' => 'calon@example.com',
            'pekerjaan_ortu' => null,
            'alamat' => 'Serpong',
            'status' => 'Ditolak',
        ];
    }
}
