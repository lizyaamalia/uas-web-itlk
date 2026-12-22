<?php

namespace Tests\Feature;

use App\Models\Researcher;
use App\Models\StudyProgram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResearcherPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_direktori_dosen_menampilkan_semua_peneliti(): void
    {
        $this->seed();

        $response = $this->get('/peneliti');

        $response->assertOk()
            ->assertSee('Direktori Dosen Peneliti')
            ->assertSee('Cari nama atau keahlian...')
            ->assertSee('Menampilkan 1–6 dari 6 dosen peneliti');

        foreach (Researcher::orderBy('name')->get() as $researcher) {
            $response->assertSee($researcher->name);
            $response->assertSee('NIDN: '.$researcher->nidn);
        }
    }

    public function test_pencarian_nama_dan_kepakaran_serta_filter_prodi(): void
    {
        $this->seed();

        $this->get('/peneliti?q=Ratna')
            ->assertOk()
            ->assertSee('Dr. Ratna Sari, M.Kom.')
            ->assertDontSee('Prof. Dr. Ir. Bambang Kusuma, M.T.');

        $this->get('/peneliti?q=Geoteknik')
            ->assertOk()
            ->assertSee('Prof. Dr. Ir. Bambang Kusuma, M.T.')
            ->assertDontSee('Dr. Ratna Sari, M.Kom.');

        $this->get('/peneliti?prodi=teknik-informatika')
            ->assertOk()
            ->assertSee('Dr. Ratna Sari, M.Kom.')
            ->assertSee('Ir. Bagus Pratama, M.T.')
            ->assertDontSee('Prof. Dr. Ir. Bambang Kusuma, M.T.');

        $this->get('/peneliti?q=Edge&prodi=teknik-informatika')
            ->assertOk()
            ->assertSee('Dr. Ratna Sari, M.Kom.')
            ->assertDontSee('Ir. Bagus Pratama, M.T.');
    }

    public function test_pesan_dosen_tidak_ditemukan_tampil(): void
    {
        $this->seed();

        $this->get('/peneliti?q=tidakadadosen')
            ->assertOk()
            ->assertSee('Dosen peneliti tidak ditemukan')
            ->assertSee('Reset Pencarian');
    }

    public function test_direktori_dosen_terpaginasi(): void
    {
        $this->seed();

        $programId = StudyProgram::first()->id;

        foreach (range(1, 8) as $i) {
            Researcher::create([
                'study_program_id' => $programId,
                'name' => 'Dosen Uji '.$i,
                'slug' => 'dosen-uji-'.$i,
                'nidn' => '99000000'.$i,
                'position' => 'Lektor',
                'email' => 'dosen'.$i.'@itlk.ac.id',
                'expertise' => 'Riset Uji '.$i,
                'bio' => 'Biografi dosen uji '.$i.'.',
            ]);
        }

        $this->get('/peneliti')
            ->assertOk()
            ->assertSee('Menampilkan 1–12 dari 14 dosen peneliti')
            ->assertSee('Dosen Uji 8')
            ->assertDontSee('Prof. Dr. Ir. Bambang Kusuma, M.T.');

        $this->get('/peneliti?page=2')
            ->assertOk()
            ->assertSee('Prof. Dr. Ir. Bambang Kusuma, M.T.')
            ->assertSee('Halaman 2 dari 2');
    }

    public function test_profil_dosen_menampilkan_biografi_dan_daftar_publikasi(): void
    {
        $this->seed();

        $researcher = Researcher::where('slug', 'dr-ratna-sari-mkom')->firstOrFail();

        $response = $this->get('/peneliti/'.$researcher->slug);

        $response->assertOk()
            ->assertSee($researcher->name)
            ->assertSee($researcher->nidn)
            ->assertSee($researcher->email)
            ->assertSee($researcher->expertise)
            ->assertSee('Biografi &amp; Fokus Riset', false)
            ->assertSee('Daftar Publikasi Terkait')
            ->assertSee('Optimasi Jaringan Cerdas Berbasis Edge Computing untuk Pemantauan Ekosistem Gambut Tropis')
            ->assertSee('Kembali ke Direktori Dosen');
    }

    public function test_slug_dosen_tidak_ditemukan_mengembalikan_404(): void
    {
        $this->seed();

        $this->get('/peneliti/dosen-yang-tidak-ada')->assertNotFound();
    }
}
