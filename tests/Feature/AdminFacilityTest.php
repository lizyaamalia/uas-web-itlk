<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminFacilityTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    public function test_admin_dapat_melihat_daftar_dan_mencari_fasilitas(): void
    {
        $this->seed();

        $this->actingAs($this->admin())
            ->get('/admin/facilities')
            ->assertOk()
            ->assertSee('Daftar Fasilitas')
            ->assertSee('Tambah Fasilitas')
            ->assertSee('Perpustakaan Digital');

        $this->actingAs($this->admin())
            ->get('/admin/facilities?q=Mikrogrid')
            ->assertOk()
            ->assertSee('Lab Mikrogrid Surya')
            ->assertDontSee('Inkubator Inovasi');
    }

    public function test_admin_dapat_menambah_fasilitas_dengan_gambar(): void
    {
        Storage::fake('public');
        $this->seed();

        $this->actingAs($this->admin())
            ->get('/admin/facilities/create')
            ->assertOk()
            ->assertSee('Tambah Fasilitas');

        $response = $this->actingAs($this->admin())->post('/admin/facilities', [
            'name' => 'Ruang Studio Multimedia',
            'description' => 'Studio untuk produksi konten digital mahasiswa.',
            'icon' => 'videocam',
            'image' => UploadedFile::fake()->image('fasilitas.jpg'),
        ]);

        $response->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('success');

        $facility = Facility::where('name', 'Ruang Studio Multimedia')->firstOrFail();
        $this->assertSame('videocam', $facility->icon);
        $this->assertStringStartsWith('facilities/', $facility->image);
        Storage::disk('public')->assertExists($facility->image);
    }

    public function test_admin_dapat_memperbarui_fasilitas_dan_mengganti_gambar_lama(): void
    {
        Storage::fake('public');
        $this->seed();
        $facility = Facility::create([
            'name' => 'Fasilitas Lama',
            'description' => 'Deskripsi lama.',
            'icon' => 'apartment',
            'image' => 'facilities/lama.jpg',
        ]);
        Storage::disk('public')->put('facilities/lama.jpg', 'old-image');

        $this->actingAs($this->admin())
            ->get('/admin/facilities/'.$facility->id.'/edit')
            ->assertOk()
            ->assertSee('Edit Fasilitas')
            ->assertSee('Fasilitas Lama');

        $response = $this->actingAs($this->admin())->put('/admin/facilities/'.$facility->id, [
            'name' => 'Fasilitas Baru',
            'description' => 'Deskripsi baru.',
            'icon' => 'science',
            'image' => UploadedFile::fake()->image('baru.jpg'),
        ]);

        $response->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('success');

        $facility->refresh();
        $this->assertSame('Fasilitas Baru', $facility->name);
        $this->assertSame('science', $facility->icon);
        $this->assertStringStartsWith('facilities/', $facility->image);
        Storage::disk('public')->assertMissing('facilities/lama.jpg');
        Storage::disk('public')->assertExists($facility->image);
    }

    public function test_admin_dapat_menghapus_fasilitas_dan_gambarnya(): void
    {
        Storage::fake('public');
        $this->seed();
        $facility = Facility::firstOrFail();
        $image = 'facilities/hapus.jpg';
        Storage::disk('public')->put($image, 'image');
        $facility->update(['image' => $image]);

        $response = $this->actingAs($this->admin())
            ->delete('/admin/facilities/'.$facility->id);

        $response->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
        Storage::disk('public')->assertMissing($image);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/admin/facilities')->assertRedirect('/admin/login');
    }
}
