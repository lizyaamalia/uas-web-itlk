<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\News;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_daftar_berita_menampilkan_berita_dan_pengumuman(): void
    {
        $this->seed();

        $response = $this->get('/berita');

        $response->assertOk()
            ->assertSee('Berita Kampus')
            ->assertSee('Daftar Pengumuman')
            ->assertSee('Baca Detail Berita')
            ->assertSee('Pengumuman', true);

        foreach (News::orderByDesc('published_at')->get() as $news) {
            $response->assertSee($news->title);
        }

        foreach (Announcement::orderByDesc('published_at')->limit(3)->get() as $announcement) {
            $response->assertSee($announcement->title);
        }
    }

    public function test_detail_berita_menampilkan_judul_tanggal_dan_isi(): void
    {
        $this->seed();

        $news = News::where('slug', 'tim-robotika-itlk-raih-hibah-riset-ai-nasional-2026')->firstOrFail();

        $response = $this->get('/berita/'.$news->slug);

        $response->assertOk()
            ->assertSee($news->title)
            ->assertSee('20 Desember 2026')
            ->assertSee('Humas ITLK')
            ->assertSee('Kembali ke Daftar Berita')
            ->assertSee('Tim peneliti lintas program studi');
    }

    public function test_slug_berita_tidak_ditemukan_mengembalikan_404(): void
    {
        $this->seed();

        $this->get('/berita/berita-yang-tidak-ada')->assertNotFound();
    }

    public function test_daftar_berita_terpaginasi(): void
    {
        $this->seed();

        foreach (range(1, 9) as $i) {
            News::create([
                'title' => 'Berita Tambahan '.$i,
                'slug' => 'berita-tambahan-'.$i,
                'category' => 'Akademik',
                'body' => 'Isi berita tambahan '.$i.'.',
                'published_at' => now()->subDays(30 + $i),
            ]);
        }

        $this->get('/berita')
            ->assertOk()
            ->assertSee('Berita Tambahan 1')
            ->assertDontSee('Berita Tambahan 9');

        $this->get('/berita?page=2')
            ->assertOk()
            ->assertSee('Berita Tambahan 9')
            ->assertSee('Halaman 2 dari 2');
    }
}
