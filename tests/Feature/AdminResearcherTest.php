<?php

namespace Tests\Feature;

use App\Models\Researcher;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminResearcherTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    public function test_admin_dapat_melihat_daftar_dan_mencari_dosen_peneliti(): void
    {
        $this->seed();

        $this->actingAs($this->admin())
            ->get('/admin/researchers')
            ->assertOk()
            ->assertSee('Daftar Dosen Peneliti')
            ->assertSee('Tambah Dosen Peneliti')
            ->assertSee('Dr. Ratna Sari, M.Kom.');

        $this->actingAs($this->admin())
            ->get('/admin/researchers?q=Ratna')
            ->assertOk()
            ->assertSee('Dr. Ratna Sari, M.Kom.')
            ->assertDontSee('Dr. Maya Lestari, M.Si.');
    }

    public function test_admin_dapat_menambah_dosen_peneliti_dengan_foto(): void
    {
        Storage::fake('public');
        $this->seed();
        $program = StudyProgram::firstOrFail();

        $this->actingAs($this->admin())
            ->get('/admin/researchers/create')
            ->assertOk()
            ->assertSee('Tambah Dosen Peneliti')
            ->assertSee($program->name);

        $response = $this->actingAs($this->admin())->post('/admin/researchers', [
            'study_program_id' => $program->id,
            'name' => 'Dr. Penguji Baru, M.Kom.',
            'nidn' => '0912345678',
            'position' => 'Lektor',
            'email' => 'penguji@itlk.ac.id',
            'expertise' => 'Rekayasa Perangkat Lunak',
            'bio' => 'Profil singkat dosen penguji.',
            'photo' => UploadedFile::fake()->image('foto.jpg'),
        ]);

        $response->assertRedirect(route('admin.researchers.index'))
            ->assertSessionHas('success');

        $researcher = Researcher::where('name', 'Dr. Penguji Baru, M.Kom.')->firstOrFail();
        $this->assertSame('dr-penguji-baru-mkom', $researcher->slug);
        $this->assertStringStartsWith('researchers/', $researcher->photo);
        Storage::disk('public')->assertExists($researcher->photo);
    }

    public function test_admin_dapat_memperbarui_dosen_peneliti_dan_mengganti_foto_lama(): void
    {
        Storage::fake('public');
        $this->seed();
        $program = StudyProgram::firstOrFail();

        $researcher = Researcher::create([
            'study_program_id' => $program->id,
            'name' => 'Dosen Lama',
            'slug' => 'dosen-lama',
            'expertise' => 'Keahlian Lama',
            'photo' => 'researchers/lama.jpg',
        ]);
        Storage::disk('public')->put('researchers/lama.jpg', 'old-photo');

        $this->actingAs($this->admin())
            ->get('/admin/researchers/'.$researcher->id.'/edit')
            ->assertOk()
            ->assertSee('Edit Dosen Peneliti')
            ->assertSee('Dosen Lama');

        $response = $this->actingAs($this->admin())->put('/admin/researchers/'.$researcher->id, [
            'study_program_id' => $program->id,
            'name' => 'Dosen Baru',
            'nidn' => '0912345679',
            'position' => 'Lektor Kepala',
            'email' => 'baru@itlk.ac.id',
            'expertise' => 'Keahlian Baru',
            'bio' => 'Bio baru.',
            'photo' => UploadedFile::fake()->image('baru.jpg'),
        ]);

        $response->assertRedirect(route('admin.researchers.index'))
            ->assertSessionHas('success');

        $researcher->refresh();
        $this->assertSame('Dosen Baru', $researcher->name);
        $this->assertSame('dosen-baru', $researcher->slug);
        $this->assertStringStartsWith('researchers/', $researcher->photo);
        Storage::disk('public')->assertMissing('researchers/lama.jpg');
        Storage::disk('public')->assertExists($researcher->photo);
    }

    public function test_admin_dapat_menghapus_dosen_peneliti_dan_fotonya(): void
    {
        Storage::fake('public');
        $this->seed();
        $researcher = Researcher::firstOrFail();
        $photo = 'researchers/hapus.jpg';
        Storage::disk('public')->put($photo, 'photo');
        $researcher->update(['photo' => $photo]);

        $response = $this->actingAs($this->admin())
            ->delete('/admin/researchers/'.$researcher->id);

        $response->assertRedirect(route('admin.researchers.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('researchers', ['id' => $researcher->id]);
        Storage::disk('public')->assertMissing($photo);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/admin/researchers')->assertRedirect('/admin/login');
    }
}
