<?php

namespace Tests\Feature;

use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminStudyProgramTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    public function test_admin_dapat_melihat_daftar_dan_mencari_program_studi(): void
    {
        $this->seed();

        $this->actingAs($this->admin())
            ->get('/admin/study-programs')
            ->assertOk()
            ->assertSee('Daftar Program Studi')
            ->assertSee('Tambah Program Studi')
            ->assertSee('Teknik Informatika');

        $this->actingAs($this->admin())
            ->get('/admin/study-programs?q=Sains+Data')
            ->assertOk()
            ->assertSee('Sains Data Terapan')
            ->assertDontSee('Teknik Sipil &amp; Lingkungan', false);
    }

    public function test_admin_dapat_menambah_program_studi(): void
    {
        $this->seed();

        $this->actingAs($this->admin())
            ->get('/admin/study-programs/create')
            ->assertOk()
            ->assertSee('Tambah Program Studi');

        $response = $this->actingAs($this->admin())->post('/admin/study-programs', [
            'name' => 'Teknologi Informasi Terapan',
            'degree' => 'Sarjana Terapan (D4)',
            'accreditation' => 'Akreditasi Baik Sekali',
            'description' => 'Program studi baru untuk pengujian.',
        ]);

        $response->assertRedirect(route('admin.study-programs.index'))
            ->assertSessionHas('success');

        $program = StudyProgram::where('name', 'Teknologi Informasi Terapan')->firstOrFail();
        $this->assertSame('teknologi-informasi-terapan', $program->slug);
        $this->assertSame('Sarjana Terapan (D4)', $program->degree);
    }

    public function test_admin_dapat_memperbarui_dan_menghapus_program_studi(): void
    {
        $this->seed();
        $program = StudyProgram::create([
            'name' => 'Program Uji',
            'slug' => 'program-uji',
            'degree' => 'Sarjana (S1)',
            'description' => 'Deskripsi awal.',
        ]);

        $this->actingAs($this->admin())
            ->get('/admin/study-programs/'.$program->id.'/edit')
            ->assertOk()
            ->assertSee('Edit Program Studi')
            ->assertSee('Program Uji');

        $response = $this->actingAs($this->admin())->put('/admin/study-programs/'.$program->id, [
            'name' => 'Program Uji Revisi',
            'degree' => 'Magister (S2)',
            'accreditation' => 'Akreditasi Unggul',
            'description' => 'Deskripsi hasil revisi.',
        ]);

        $response->assertRedirect(route('admin.study-programs.index'))
            ->assertSessionHas('success');

        $program->refresh();
        $this->assertSame('Program Uji Revisi', $program->name);
        $this->assertSame('program-uji-revisi', $program->slug);
        $this->assertSame('Magister (S2)', $program->degree);

        $deleteResponse = $this->actingAs($this->admin())
            ->delete('/admin/study-programs/'.$program->id);

        $deleteResponse->assertRedirect(route('admin.study-programs.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);
    }

    public function test_validasi_program_studi_wajib_isi_kolom_utama(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/study-programs', [])
            ->assertSessionHasErrors(['name', 'degree', 'description']);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/admin/study-programs')->assertRedirect('/admin/login');
    }
}
