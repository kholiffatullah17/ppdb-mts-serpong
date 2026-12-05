<?php

namespace Tests\Feature;

use App\Models\Biaya;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBiayaManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_registration_fees(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->post(route('admin.biaya.store'), [
                'nama' => 'Buku Paket',
                'kategori' => 'administrasi',
                'nominal' => 350000,
            ])
            ->assertRedirect(route('admin.dashboard').'#biaya')
            ->assertSessionHas('biaya-status', 'Biaya pendaftaran berhasil ditambahkan.');

        $biaya = Biaya::where('nama', 'Buku Paket')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('home'))
            ->assertOk()
            ->assertSeeText('Buku Paket')
            ->assertSeeText('Rp 350.000');

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('Kelola Biaya Pendaftaran')
            ->assertSee('id="createBiayaButton"', false)
            ->assertSee('class="btn btn-sm btn-outline-primary js-edit-biaya"', false)
            ->assertSee('js-delete-biaya-form', false);

        $this->actingAs($admin)
            ->patch(route('admin.biaya.update', $biaya), [
                'nama' => 'Buku Paket Baru',
                'kategori' => 'seragam',
                'nominal' => 400000,
            ])
            ->assertRedirect(route('admin.dashboard').'#biaya')
            ->assertSessionHas('biaya-status', 'Biaya pendaftaran berhasil diperbarui.');

        $this->assertDatabaseHas('biayas', [
            'id' => $biaya->id,
            'nama' => 'Buku Paket Baru',
            'kategori' => 'seragam',
            'nominal' => 400000,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.biaya.delete', $biaya))
            ->assertRedirect(route('admin.dashboard').'#biaya')
            ->assertSessionHas('biaya-status', 'Biaya Buku Paket Baru berhasil dihapus.');

        $this->assertDatabaseMissing('biayas', ['id' => $biaya->id]);
    }

    public function test_non_admin_cannot_manage_registration_fees(): void
    {
        $user = User::factory()->create();
        $biaya = Biaya::where('kategori', 'administrasi')->firstOrFail();

        $this->actingAs($user)
            ->post(route('admin.biaya.store'), [
                'nama' => 'Biaya Baru',
                'kategori' => 'administrasi',
                'nominal' => 100000,
            ])
            ->assertForbidden();

        $this->actingAs($user)
            ->patch(route('admin.biaya.update', $biaya), [
                'nama' => 'Biaya Diubah',
                'kategori' => 'administrasi',
                'nominal' => 100000,
            ])
            ->assertForbidden();

        $this->actingAs($user)
            ->delete(route('admin.biaya.delete', $biaya))
            ->assertForbidden();

        $this->assertDatabaseHas('biayas', ['id' => $biaya->id]);
    }

    public function test_invalid_fee_data_is_not_created(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->from(route('admin.dashboard'))
            ->post(route('admin.biaya.store'), [
                'nama' => '',
                'kategori' => 'lainnya',
                'nominal' => -1,
            ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHasErrorsIn('biaya', ['nama', 'kategori', 'nominal']);

        $this->assertDatabaseMissing('biayas', ['nama' => '']);
    }

    public function test_public_fee_modal_is_hidden_when_there_are_no_fees(): void
    {
        Biaya::query()->delete();

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('id="biayaModal"', false)
            ->assertDontSee('Rincian Biaya PPDB');
    }
}
