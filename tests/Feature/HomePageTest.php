<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Publication;
use App\Models\Researcher;
use App\Models\StudyProgram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_menampilkan_konten_publik_dari_data_contoh(): void
    {
        $this->seed();

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Menerangi Inovasi Teknologi dari Jantung Khatulistiwa')
            ->assertSee('Sambutan Rektor')
            ->assertSee('Berita Kampus')
            ->assertSee('Pengumuman')
            ->assertSee('Visi ')
            ->assertSee('Misi Utama')
            ->assertSee('Program Studi Unggulan')
            ->assertSee('Fasilitas Riset &amp; Pembelajaran', false)
            ->assertSee('Publikasi Ilmiah Terbaru')
            ->assertSee('Masuk Admin');

        foreach (News::orderByDesc('published_at')->limit(3)->get() as $news) {
            $response->assertSee($news->title);
        }

        foreach (Announcement::orderByDesc('published_at')->limit(3)->get() as $announcement) {
            $response->assertSee($announcement->title);
        }

        foreach (StudyProgram::withCount('researchers')->get() as $program) {
            $response->assertSee($program->name);
        }

        foreach (Facility::get() as $facility) {
            $response->assertSee($facility->name);
        }

        foreach (Publication::published()->orderByDesc('year')->orderBy('id')->limit(3)->get() as $publication) {
            $response->assertSee($publication->title);
        }

        $response->assertSee(number_format(Researcher::count(), 0, ',', '.'));
    }
}
