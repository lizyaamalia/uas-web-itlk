<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminNewsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    public function test_admin_dapat_melihat_daftar_dan_mencari_berita(): void
    {
        $this->seed();

        $this->actingAs($this->admin())
            ->get('/admin/news')
            ->assertOk()
            ->assertSee('Daftar Berita')
            ->assertSee('Tambah Berita')
            ->assertSee('Tim Robotika ITLK Raih Hibah Riset AI Nasional 2026');

        $this->actingAs($this->admin())
            ->get('/admin/news?q=Robotika')
            ->assertOk()
            ->assertSee('Tim Robotika ITLK Raih Hibah Riset AI Nasional 2026')
            ->assertDontSee('ITLK Gelar Konferensi Nasional Teknologi Tropis 2026');
    }

    public function test_admin_dapat_menambah_berita_dengan_gambar(): void
    {
        Storage::fake('public');
        $this->seed();

        $this->actingAs($this->admin())
            ->get('/admin/news/create')
            ->assertOk()
            ->assertSee('Tambah Berita');

        $response = $this->actingAs($this->admin())->post('/admin/news', [
            'title' => 'Berita Baru dari Pengujian',
            'category' => 'Akademik',
            'body' => 'Isi berita baru untuk pengujian.',
            'published_at' => '2026-12-22 10:00:00',
            'image' => UploadedFile::fake()->image('berita.jpg'),
        ]);

        $response->assertRedirect(route('admin.news.index'))
            ->assertSessionHas('success');

        $news = News::where('title', 'Berita Baru dari Pengujian')->firstOrFail();
        $this->assertSame('berita-baru-dari-pengujian', $news->slug);
        $this->assertStringStartsWith('news/', $news->image);
        Storage::disk('public')->assertExists($news->image);
    }

    public function test_admin_dapat_memperbarui_berita_dan_mengganti_gambar_lama(): void
    {
        Storage::fake('public');
        $this->seed();
        $news = News::firstOrFail();
        $oldImage = 'news/lama.jpg';
        Storage::disk('public')->put($oldImage, 'old-image');
        $news->update(['image' => $oldImage]);

        $this->actingAs($this->admin())
            ->get('/admin/news/'.$news->id.'/edit')
            ->assertOk()
            ->assertSee('Edit Berita')
            ->assertSee($news->title);

        $response = $this->actingAs($this->admin())->put('/admin/news/'.$news->id, [
            'title' => 'Judul Berita Revisi',
            'category' => 'Energi Bersih',
            'body' => 'Isi berita hasil revisi.',
            'published_at' => '2026-12-23 09:30:00',
            'image' => UploadedFile::fake()->image('baru.jpg'),
        ]);

        $response->assertRedirect(route('admin.news.index'))
            ->assertSessionHas('success');

        $news->refresh();
        $this->assertSame('Judul Berita Revisi', $news->title);
        $this->assertSame('judul-berita-revisi', $news->slug);
        $this->assertStringStartsWith('news/', $news->image);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($news->image);
    }

    public function test_admin_dapat_menghapus_berita_dan_gambarnya(): void
    {
        Storage::fake('public');
        $this->seed();
        $news = News::firstOrFail();
        $image = 'news/hapus.jpg';
        Storage::disk('public')->put($image, 'image');
        $news->update(['image' => $image]);

        $response = $this->actingAs($this->admin())
            ->delete('/admin/news/'.$news->id);

        $response->assertRedirect(route('admin.news.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('news', ['id' => $news->id]);
        Storage::disk('public')->assertMissing($image);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/admin/news')->assertRedirect('/admin/login');
    }
}
