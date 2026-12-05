<?php

namespace Tests\Feature;

use App\Models\TenagaPendidik;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTeacherDirectoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_shows_five_teachers_and_the_complete_directory_in_a_modal(): void
    {
        foreach (range(1, 6) as $number) {
            TenagaPendidik::create([
                'nama' => 'Guru '.$number,
                'jabatan' => 'Pengajar',
                'deskripsi' => 'Deskripsi guru '.$number,
            ]);
        }

        $response = $this->get(route('home'))
            ->assertOk()
            ->assertSee('id="teacherDirectoryModal"', false)
            ->assertSee('Lihat Semua Tenaga Pendidik')
            ->assertSeeText('Guru 6');

        $this->assertSame(5, substr_count($response->getContent(), 'teacher-image-wrapper'));
        $this->assertSame(6, substr_count($response->getContent(), '<article class="teacher-directory-card">'));
    }

    public function test_homepage_does_not_show_the_full_directory_button_for_five_teachers(): void
    {
        foreach (range(1, 5) as $number) {
            TenagaPendidik::create([
                'nama' => 'Guru '.$number,
                'jabatan' => 'Pengajar',
            ]);
        }

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('id="teacherDirectoryModal"', false)
            ->assertDontSee('Lihat Semua Tenaga Pendidik');
    }
}
