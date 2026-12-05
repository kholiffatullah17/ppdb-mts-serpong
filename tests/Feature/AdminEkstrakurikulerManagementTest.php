<?php

namespace Tests\Feature;

use App\Models\Ekstrakurikuler;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminEkstrakurikulerManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_extracurricular_activities(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->post(route('admin.ekstrakurikuler.store'), [
                'nama' => 'Klub Sains',
                'deskripsi' => 'Eksperimen dan kegiatan sains.',
                'ikon' => 'lni lni-bulb',
            ])
            ->assertRedirect(route('admin.dashboard').'#ekstrakurikuler')
            ->assertSessionHas('ekstrakurikuler-status', 'Ekstrakurikuler berhasil ditambahkan.');

        $kegiatan = Ekstrakurikuler::where('nama', 'Klub Sains')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('home'))
            ->assertOk()
            ->assertSeeText('Klub Sains')
            ->assertSeeText('Eksperimen dan kegiatan sains.');

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('Kelola Ekstrakurikuler')
            ->assertSee('id="createEkstrakurikulerButton"', false)
            ->assertSee('name="ikon"', false);

        $this->actingAs($admin)
            ->patch(route('admin.ekstrakurikuler.update', $kegiatan), [
                'nama' => 'Klub Sains Terapan',
                'deskripsi' => 'Belajar sains melalui praktik.',
                'ikon' => 'lni lni-flask',
            ])
            ->assertRedirect(route('admin.dashboard').'#ekstrakurikuler')
            ->assertSessionHas('ekstrakurikuler-status', 'Ekstrakurikuler berhasil diperbarui.');

        $this->assertDatabaseHas('ekstrakurikulers', [
            'id' => $kegiatan->id,
            'nama' => 'Klub Sains Terapan',
            'deskripsi' => 'Belajar sains melalui praktik.',
            'ikon' => 'lni lni-flask',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.ekstrakurikuler.delete', $kegiatan))
            ->assertRedirect(route('admin.dashboard').'#ekstrakurikuler')
            ->assertSessionHas('ekstrakurikuler-status', 'Ekstrakurikuler Klub Sains Terapan berhasil dihapus.');

        $this->assertDatabaseMissing('ekstrakurikulers', ['id' => $kegiatan->id]);
    }

    public function test_invalid_extracurricular_input_is_rejected(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->from(route('admin.dashboard'))
            ->post(route('admin.ekstrakurikuler.store'), [
                'nama' => '',
                'deskripsi' => '',
                'ikon' => '',
            ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHasErrorsIn('ekstrakurikuler', ['nama', 'deskripsi', 'ikon']);

        $this->assertDatabaseCount('ekstrakurikulers', 8);
    }
}
