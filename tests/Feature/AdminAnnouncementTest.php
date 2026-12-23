<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAnnouncementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    public function test_admin_dapat_melihat_daftar_dan_mencari_pengumuman(): void
    {
        $this->seed();

        $this->actingAs($this->admin())
            ->get('/admin/announcements')
            ->assertOk()
            ->assertSee('Daftar Pengumuman')
            ->assertSee('Tambah Pengumuman')
            ->assertSee('Jadwal Registrasi Ulang Semester Genap 2026/2027');

        $this->actingAs($this->admin())
            ->get('/admin/announcements?q=Beasiswa')
            ->assertOk()
            ->assertSee('Pembukaan Beasiswa Riset Pascasarjana Lentera')
            ->assertDontSee('Jadwal Registrasi Ulang Semester Genap 2026/2027');
    }

    public function test_admin_dapat_menambah_pengumuman(): void
    {
        $this->seed();

        $this->actingAs($this->admin())
            ->get('/admin/announcements/create')
            ->assertOk()
            ->assertSee('Tambah Pengumuman');

        $response = $this->actingAs($this->admin())->post('/admin/announcements', [
            'title' => 'Pengumuman Baru dari Pengujian',
            'category' => 'Penting',
            'body' => 'Isi pengumuman baru untuk pengujian.',
            'published_at' => '2026-12-22 08:00:00',
        ]);

        $response->assertRedirect(route('admin.announcements.index'))
            ->assertSessionHas('success');

        $announcement = Announcement::where('title', 'Pengumuman Baru dari Pengujian')->firstOrFail();
        $this->assertSame('Penting', $announcement->category);
        $this->assertSame('2026-12-22 08:00:00', $announcement->published_at->format('Y-m-d H:i:s'));
    }

    public function test_admin_dapat_memperbarui_dan_menghapus_pengumuman(): void
    {
        $this->seed();
        $announcement = Announcement::firstOrFail();

        $this->actingAs($this->admin())
            ->get('/admin/announcements/'.$announcement->id.'/edit')
            ->assertOk()
            ->assertSee('Edit Pengumuman')
            ->assertSee($announcement->title);

        $response = $this->actingAs($this->admin())->put('/admin/announcements/'.$announcement->id, [
            'title' => 'Judul Pengumuman Revisi',
            'category' => 'Seminar',
            'body' => 'Isi pengumuman hasil revisi.',
            'published_at' => '2026-12-23 09:00:00',
        ]);

        $response->assertRedirect(route('admin.announcements.index'))
            ->assertSessionHas('success');

        $announcement->refresh();
        $this->assertSame('Judul Pengumuman Revisi', $announcement->title);
        $this->assertSame('Seminar', $announcement->category);

        $deleteResponse = $this->actingAs($this->admin())
            ->delete('/admin/announcements/'.$announcement->id);

        $deleteResponse->assertRedirect(route('admin.announcements.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }

    public function test_validasi_pengumuman_wajib_isi_judul_dan_tanggal(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/announcements', [])
            ->assertSessionHasErrors(['title', 'body', 'published_at']);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/admin/announcements')->assertRedirect('/admin/login');
    }
}
