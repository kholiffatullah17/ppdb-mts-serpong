<?php

namespace Tests\Feature;

use App\Models\TenagaPendidik;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTenagaPendidikManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_teacher_data(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['nisn' => '241011402461']);

        $this->actingAs($admin)
            ->post(route('admin.tenaga-pendidik.store'), [
                'nama' => 'Ahmad Syahrullah',
                'jabatan' => 'Kepala MTs Serpong',
                'deskripsi' => 'Memimpin madrasah.',
                'foto' => UploadedFile::fake()->create('guru.jpg', 10, 'image/jpeg'),
            ])
            ->assertRedirect(route('admin.dashboard').'#tenaga-pendidik')
            ->assertSessionHas('tenaga-pendidik-status', 'Data tenaga pendidik berhasil ditambahkan.');

        $pendidik = TenagaPendidik::firstOrFail();
        $oldPhoto = $pendidik->foto;
        Storage::disk('public')->assertExists($oldPhoto);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('Ahmad Syahrullah')
            ->assertSee('id="createTenagaPendidikButton"', false)
            ->assertSee('class="btn btn-sm btn-outline-primary js-edit-tenaga-pendidik"', false)
            ->assertSee('js-delete-tenaga-pendidik-form', false);

        $this->actingAs($admin)
            ->get(route('home'))
            ->assertOk()
            ->assertSeeText('Ahmad Syahrullah')
            ->assertSeeText('Kepala MTs Serpong');

        $this->actingAs($admin)
            ->patch(route('admin.tenaga-pendidik.update', $pendidik), [
                'nama' => 'Ahmad Syahrullah Diperbarui',
                'jabatan' => 'Kepala Madrasah',
                'deskripsi' => 'Deskripsi diperbarui.',
            ])
            ->assertRedirect(route('admin.dashboard').'#tenaga-pendidik');

        $pendidik->refresh();
        $this->assertSame('Ahmad Syahrullah Diperbarui', $pendidik->nama);
        $this->assertSame('Kepala Madrasah', $pendidik->jabatan);
        $this->assertSame($oldPhoto, $pendidik->foto);
        Storage::disk('public')->assertExists($oldPhoto);

        $this->actingAs($admin)
            ->delete(route('admin.tenaga-pendidik.delete', $pendidik))
            ->assertRedirect(route('admin.dashboard').'#tenaga-pendidik')
            ->assertSessionHas('tenaga-pendidik-status', 'Data tenaga pendidik berhasil dihapus.');

        $this->assertDatabaseMissing('tenaga_pendidiks', ['id' => $pendidik->id]);
        Storage::disk('public')->assertMissing($oldPhoto);
    }

    public function test_non_admin_cannot_manage_teacher_data(): void
    {
        $user = User::factory()->create();
        $pendidik = TenagaPendidik::create([
            'nama' => 'Guru',
            'jabatan' => 'Pengajar',
        ]);

        $this->actingAs($user)
            ->post(route('admin.tenaga-pendidik.store'), [
                'nama' => 'Guru Baru',
                'jabatan' => 'Pengajar',
            ])
            ->assertForbidden();

        $this->actingAs($user)
            ->patch(route('admin.tenaga-pendidik.update', $pendidik), [
                'nama' => 'Guru Diperbarui',
                'jabatan' => 'Pengajar',
            ])
            ->assertForbidden();

        $this->actingAs($user)
            ->delete(route('admin.tenaga-pendidik.delete', $pendidik))
            ->assertForbidden();

        $this->assertDatabaseHas('tenaga_pendidiks', [
            'id' => $pendidik->id,
            'nama' => 'Guru',
        ]);
    }

    public function test_invalid_teacher_data_is_not_created(): void
    {
        $admin = User::factory()->create(['nisn' => '241011402461']);

        $this->actingAs($admin)
            ->from(route('admin.dashboard'))
            ->post(route('admin.tenaga-pendidik.store'), [
                'nama' => '',
                'jabatan' => 'Pengajar',
            ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHasErrorsIn('tenagaPendidik', 'nama');

        $this->assertDatabaseCount('tenaga_pendidiks', 0);
    }
}
