<?php

namespace Tests\Feature;

use App\Models\Announcement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnnouncementPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_pengumuman_menampilkan_daftar_terurut_terbaru(): void
    {
        $this->seed();

        $response = $this->get('/pengumuman');

        $response->assertOk()
            ->assertSee('Pengumuman')
            ->assertSee('Edaran dan jadwal resmi akademik.')
            ->assertDontSee('Daftar Pengumuman');

        $ordered = Announcement::orderByDesc('published_at')->get();
        $response->assertSeeInOrder($ordered->pluck('title')->all());
        $response->assertSeeInOrder($ordered->pluck('body')->all());
    }

    public function test_halaman_pengumuman_kosong_menampilkan_pesan(): void
    {
        $this->seed();
        Announcement::query()->delete();

        $this->get('/pengumuman')
            ->assertOk()
            ->assertSee('Belum ada pengumuman.');
    }

    public function test_daftar_pengumuman_terpaginasi(): void
    {
        $this->seed();

        foreach (range(1, 9) as $i) {
            Announcement::create([
                'title' => 'Pengumuman Tambahan '.$i,
                'category' => 'Akademik',
                'body' => 'Isi pengumuman tambahan '.$i.'.',
                'published_at' => now()->subDays(30 + $i),
            ]);
        }

        $this->get('/pengumuman')
            ->assertOk()
            ->assertSee('Pengumuman Tambahan 1')
            ->assertDontSee('Pengumuman Tambahan 9');

        $this->get('/pengumuman?page=2')
            ->assertOk()
            ->assertSee('Pengumuman Tambahan 9')
            ->assertSee('Halaman 2 dari 2');
    }
}
