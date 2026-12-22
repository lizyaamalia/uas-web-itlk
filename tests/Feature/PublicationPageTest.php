<?php

namespace Tests\Feature;

use App\Models\Publication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class PublicationPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_daftar_publikasi_menampilkan_data_dan_kontrol_filter(): void
    {
        $this->seed();

        $response = $this->get('/publikasi');

        $response->assertOk()
            ->assertSee('Publikasi Ilmiah')
            ->assertSee('Cari Publikasi')
            ->assertSee('Terapkan Filter')
            ->assertSee('Menampilkan 1–10 dari 18 publikasi')
            ->assertSee('Optimasi Jaringan Cerdas Berbasis Edge Computing untuk Pemantauan Ekosistem Gambut Tropis');
    }

    public function test_pencarian_mencocokkan_judul_abstrak_penulis_dan_doi(): void
    {
        $this->seed();

        $this->get('/publikasi?q=Edge+Computing')
            ->assertOk()
            ->assertSee('Optimasi Jaringan Cerdas Berbasis Edge Computing untuk Pemantauan Ekosistem Gambut Tropis')
            ->assertDontSee('Geoteknik Lahan Basah');

        $this->get('/publikasi?q=kuat+tekan+bebas')
            ->assertOk()
            ->assertSee('Stabilisasi Tanah Gambut dengan Campuran Abu Sekam Padi dan Kapur untuk Jalan Desa')
            ->assertDontSee('Prediksi Beban Mikrogrid');

        $this->get('/publikasi?q=Bambang+Kusuma')
            ->assertOk()
            ->assertSee('Geoteknik Lahan Basah &amp; Infrastruktur Berkelanjutan di Wilayah Tropis', false)
            ->assertDontSee('Audit Keamanan Tata Kelola Data Layanan Publik Daerah Berbasis COBIT 2019');

        $this->get('/publikasi?q=10.5123/itlk.2024.095')
            ->assertOk()
            ->assertSee('Penerapan Prinsip Privasi Berbasis Desain pada Portal Layanan Akademik')
            ->assertDontSee('Arsitektur Layanan Mikro untuk Sistem Informasi Akademik Terpadu');
    }

    public function test_filter_tahun_jenis_dan_prodi_dapat_digabung(): void
    {
        $this->seed();

        $response = $this->get('/publikasi?year=2026&type=prosiding&prodi=teknik-informatika');

        $response->assertOk()
            ->assertSee('Protokol Routing Hemat Energi untuk Sensor Banjir Perkotaan')
            ->assertDontSee('Prediksi Beban Mikrogrid Hibrida Surya-Baterai Menggunakan Transformer');
    }

    public function test_pencarian_terpaginasi_dan_parameter_tersimpan_di_url(): void
    {
        $this->seed();

        foreach (range(1, 12) as $i) {
            Publication::create([
                'title' => 'Publikasi Uji '.$i,
                'slug' => 'publikasi-uji-'.$i,
                'abstract' => 'Abstrak publikasi uji '.$i,
                'year' => 2026,
                'type' => 'jurnal',
                'venue' => 'Jurnal Uji',
                'doi' => '10.5123/itlk.uji.'.$i,
                'is_published' => true,
            ]);
        }

        $first = $this->get('/publikasi?q=Publikasi+Uji');
        $first->assertOk()
            ->assertSee('Menampilkan 1–10 dari 12 publikasi')
            ->assertSee('Publikasi Uji 1')
            ->assertDontSee('Publikasi Uji 12');

        $second = $this->get('/publikasi?q=Publikasi+Uji&page=2');
        $second->assertOk()
            ->assertSee('Menampilkan 11–12 dari 12 publikasi')
            ->assertSee('Publikasi Uji 12');
    }

    public function test_pesan_tidak_ditemukan_tampil(): void
    {
        $this->seed();

        $this->get('/publikasi?q=katakunciyangtidakada')
            ->assertOk()
            ->assertSee('Publikasi tidak ditemukan')
            ->assertSee('Reset Filter &amp; Pencarian', false);
    }

    public function test_detail_publikasi_menampilkan_metadatas(): void
    {
        $this->seed();

        $publication = Publication::where('slug', 'optimasi-jaringan-cerdas-berbasis-edge-computing-untuk-pemantauan-ekosistem-gambut-tropis')->firstOrFail();

        $response = $this->get('/publikasi/'.$publication->slug);

        $response->assertOk()
            ->assertSee($publication->title)
            ->assertSee('Jurnal Ilmiah')
            ->assertSee('Dr. Ratna Sari, M.Kom.')
            ->assertSee('Abstrak')
            ->assertSee('10.5123/itlk.2026.014')
            ->assertSee('Buka Tautan DOI')
            ->assertSee('Kembali ke Daftar Publikasi');
    }

    public function test_publikasi_belum_diterbitkan_atau_slug_tidak_ada_mengembalikan_404(): void
    {
        $this->seed();

        $draft = Publication::create([
            'title' => 'Publikasi Draf',
            'slug' => Str::slug('Publikasi Draf'),
            'abstract' => 'Abstrak draf.',
            'year' => 2026,
            'type' => 'jurnal',
            'venue' => 'Jurnal Uji',
            'doi' => '10.5123/itlk.draf.1',
            'is_published' => false,
        ]);

        $this->get('/publikasi/'.$draft->slug)->assertNotFound();
        $this->get('/publikasi/slug-yang-tidak-ada')->assertNotFound();
    }
}
