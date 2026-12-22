<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Page;
use App\Models\Publication;
use App\Models\Researcher;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $programs = collect([
            ['Teknik Informatika', 'Sarjana (S1)', 'Akreditasi Unggul', 'Rekayasa perangkat lunak, kecerdasan buatan, dan keamanan sistem terdistribusi.'],
            ['Teknik Elektro & Energi', 'Sarjana (S1)', 'Akreditasi Unggul', 'Sistem tenaga surya, mikrogrid cerdas, dan instrumentasi kendali otomatis.'],
            ['Sistem Informasi', 'Sarjana (S1)', 'Akreditasi Baik Sekali', 'Arsitektur data perusahaan, tata kelola TI, dan transformasi digital organisasi.'],
            ['Teknik Sipil & Lingkungan', 'Sarjana (S1)', 'Akreditasi Unggul', 'Rekayasa struktur tanah tropis, hidrologi, dan konstruksi ramah lingkungan.'],
            ['Sains Data Terapan', 'Magister (S2)', 'Akreditasi Unggul', 'Pemodelan statistik lanjut, pembelajaran mesin, dan analitika geospasial.'],
            ['Teknologi Industri', 'Magister (S2)', 'Akreditasi Baik Sekali', 'Optimasi rantai pasok, otomasi manufaktur, dan manajemen inovasi teknologi.'],
        ])->mapWithKeys(function (array $item) {
            [$name, $degree, $accreditation, $description] = $item;
            $program = StudyProgram::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'degree' => $degree,
                'accreditation' => $accreditation,
                'description' => $description,
            ]);

            return [$name => $program->id];
        });

        $researchers = collect([
            ['Dr. Ratna Sari, M.Kom.', 'Teknik Informatika', '0914088402', 'Lektor Kepala', 'ratna.sari@itlk.ac.id', 'Edge Computing, Internet of Things, dan Jaringan Sensor Nirkabel.', 'Menyelesaikan studi doktoral di bidang Sistem Terdistribusi dan Jaringan Sensor Cerdas. Memimpin Laboratorium Komputasi Tepi ITLK dengan fokus riset pada pemantauan lingkungan lahan basah berdaya rendah.', 'images/dosen_ratna.jpg'],
            ['Dr. Aditya Nugraha, S.T., M.Eng.', 'Teknik Elektro & Energi', '0922038701', 'Lektor Kepala', 'aditya.nugraha@itlk.ac.id', 'Mikrogrid Energi Surya, Elektronika Daya, dan Prediksi Beban Cerdas.', 'Peneliti utama pada Laboratorium Energi Terbarukan ITLK dengan fokus pada integrasi fotovoltaik, penyimpanan baterai, dan prediksi beban berbasis pembelajaran mesin.', 'images/dosen_aditya.jpg'],
            ['Prof. Dr. Ir. Bambang Kusuma, M.T.', 'Teknik Sipil & Lingkungan', '0011056903', 'Guru Besar', 'bambang.kusuma@itlk.ac.id', 'Geoteknik Lahan Basah, Stabilisasi Tanah Gambut, dan Infrastruktur Hijau.', 'Guru Besar Geoteknik yang mengepalai Pusat Kajian Infrastruktur Tropis dan aktif menyusun standar konstruksi ramah lingkungan untuk wilayah pesisir.', 'images/dosen_bambang.jpg'],
            ['Dr. Maya Lestari, M.Si.', 'Sains Data Terapan', '0917099004', 'Lektor', 'maya.lestari@itlk.ac.id', 'Penginderaan Jauh, Analitika Geospasial, dan Pemodelan Iklim Tropis.', 'Fokus pada pemodelan spasial berbasis citra satelit untuk pemantauan kekeringan lahan gambut dan mitigasi risiko kebakaran hutan.', null],
            ['Dr. Hendro Wibowo, M.T.', 'Sistem Informasi', '0920118505', 'Lektor', 'hendro.wibowo@itlk.ac.id', 'Tata Kelola TI, Audit Keamanan Informasi, dan Arsitektur Data.', 'Meneliti tata kelola data organisasi publik, keamanan sistem informasi, dan kerangka audit berbasis standar internasional.', null],
            ['Ir. Bagus Pratama, M.T.', 'Teknik Informatika', '0913029106', 'Lektor', 'bagus.pratama@itlk.ac.id', 'Arsitektur Layanan Mikro, Rekayasa Perangkat Lunak, dan Sistem Terdistribusi.', 'Berkontribusi pada pengembangan arsitektur sistem akademik terpadu dan laboratorium rekayasa perangkat lunak berbasis proyek.', null],
        ])->mapWithKeys(function (array $item) use ($programs) {
            [$name, $prodi, $nidn, $position, $email, $expertise, $bio, $photo] = $item;
            $researcher = Researcher::create([
                'study_program_id' => $programs[$prodi],
                'name' => $name,
                'slug' => Str::slug($name),
                'nidn' => $nidn,
                'position' => $position,
                'email' => $email,
                'expertise' => $expertise,
                'bio' => $bio,
                'photo' => $photo,
            ]);

            return [$name => $researcher->id];
        });

        $publications = [
            [2026, 'jurnal', 'Optimasi Jaringan Cerdas Berbasis Edge Computing untuk Pemantauan Ekosistem Gambut Tropis', ['Dr. Ratna Sari, M.Kom.', 'Ir. Bagus Pratama, M.T.'], 'Jurnal Nasional Teknik Informatika & Sistem Cerdas, Vol. 12, No. 3, hal. 142–156', '10.5123/itlk.2026.014', 'Pemantauan tinggi muka air tanah dan kelembapan lahan gambut di wilayah khatulistiwa sering menghadapi kendala keterbatasan jaringan seluler dan konsumsi daya perangkat sensor. Penelitian ini merancang arsitektur jaringan sensor nirkabel berbasis LoRaWAN yang dipadukan dengan node komputasi tepi berdaya rendah untuk melakukan agregasi serta deteksi anomali secara lokal sebelum transmisi ke pusat data.'],
            [2026, 'prosiding', 'Prediksi Beban Mikrogrid Hibrida Surya-Baterai Menggunakan Transformer', ['Dr. Aditya Nugraha, S.T., M.Eng.', 'Dr. Maya Lestari, M.Si.'], 'Konferensi Nasional Energi Berkelanjutan 2026, hal. 88–95', '10.5123/itlk.2026.009', 'Fluktuasi irradiasi matahari di wilayah khatulistiwa menuntut model prediksi beban yang adaptif terhadap perubahan cuaca mendadak. Model transformer dengan mekanisme perhatian temporal diusulkan untuk memperkirakan kebutuhan daya mikrogrid hingga 24 jam ke depan.'],
            [2025, 'buku', 'Geoteknik Lahan Basah & Infrastruktur Berkelanjutan di Wilayah Tropis', ['Prof. Dr. Ir. Bambang Kusuma, M.T.'], 'Penerbit ITLK Press, Pontianak', 'ISBN 978-623-8104-12-7', 'Buku ajar ini menyajikan prinsip penyelidikan tanah gambut, stabilitas timbunan, serta teknik konstruksi jalan dan bangunan pada lahan basah tropis. Dilengkapi studi kasus lapangan dari Kalimantan Barat untuk kebutuhan praktik mahasiswa dan insinyur.'],
            [2025, 'jurnal', 'Deteksi Dini Titik Panas Karhutla Menggunakan Citra Satelit Multispektral', ['Dr. Maya Lestari, M.Si.', 'Dr. Ratna Sari, M.Kom.'], 'Jurnal Analitika Geospasial Tropis, Vol. 8, No. 2, hal. 201–214', '10.5123/itlk.2025.042', 'Pendekatan gabungan indeks spektral dan pembelajaran mesin diterapkan untuk mengenali titik panas potensial sebelum api terbuka. Evaluasi pada citra satelit multispektral menunjukkan peningkatan presisi deteksi dibandingkan ambang batas konvensional.'],
            [2025, 'tesis', 'Audit Keamanan Tata Kelola Data Layanan Publik Daerah Berbasis COBIT 2019', ['Dr. Hendro Wibowo, M.T.', 'Ir. Bagus Pratama, M.T.'], 'Tesis Magister Sistem Informasi ITLK', '10.5123/itlk.2025.031', 'Penelitian ini menilai tingkat kematangan tata kelola data pada layanan publik daerah menggunakan kerangka COBIT 2019. Hasil audit mengidentifikasi kesenjangan kontrol akses dan merekomendasikan perbaikan pada proses pengelolaan identitas serta pencatatan aktivitas.'],
            [2024, 'prosiding', 'Arsitektur Layanan Mikro untuk Sistem Informasi Akademik Terpadu', ['Ir. Bagus Pratama, M.T.', 'Dr. Hendro Wibowo, M.T.'], 'Konferensi Nasional Rekayasa Perangkat Lunak 2024, hal. 45–52', '10.5123/itlk.2024.088', 'Migrasi dari sistem monolitik ke layanan mikro dilakukan untuk meningkatkan ketersediaan layanan akademik pada masa puncak registrasi. Artikel ini memaparkan strategi pemisahan domain, orkestrasi, dan pemantauan kinerja antarlayanan.'],
            [2026, 'jurnal', 'Stabilisasi Tanah Gambut dengan Campuran Abu Sekam Padi dan Kapur untuk Jalan Desa', ['Prof. Dr. Ir. Bambang Kusuma, M.T.'], 'Jurnal Teknik Sipil & Lingkungan Tropis, Vol. 14, No. 1, hal. 31–44', '10.5123/itlk.2026.021', 'Uji laboratorium dan uji lapangan mengevaluasi peningkatan daya dukung tanah gambut dengan bahan tambah lokal. Kombinasi abu sekam padi dan kapur menunjukkan perbaikan kuat tekan bebas yang signifikan pada lapisan permukaan.'],
            [2026, 'prosiding', 'Protokol Routing Hemat Energi untuk Sensor Banjir Perkotaan', ['Dr. Ratna Sari, M.Kom.', 'Ir. Bagus Pratama, M.T.'], 'Konferensi IoT Nusantara 2026, hal. 112–119', '10.5123/itlk.2026.035', 'Protokol routing adaptif dirancang untuk memperpanjang usia baterai jaringan sensor banjir di kawasan padat penduduk. Simulasi dan uji coba lapangan menunjukkan penurunan konsumsi energi transmisi tanpa mengorbankan latensi peringatan dini.'],
            [2026, 'jurnal', 'Model Prediksi Radiasi Surya Harian Berbasis Long Short-Term Memory di Pontianak', ['Dr. Aditya Nugraha, S.T., M.Eng.', 'Dr. Maya Lestari, M.Si.'], 'Jurnal Energi Terbarukan Khatulistiwa, Vol. 5, No. 1, hal. 12–25', '10.5123/itlk.2026.027', 'Data meteorologi tiga tahun dilatih pada arsitektur Long Short-Term Memory untuk memprediksi radiasi surya harian pada iklim equator. Model yang diusulkan menurunkan kesalahan absolut relatif dibandingkan metode regresi linier.'],
            [2025, 'jurnal', 'Kerangka Tata Kelola Data Terbuka untuk Pemerintah Daerah Kabupaten Khatulistiwa', ['Dr. Hendro Wibowo, M.T.'], 'Jurnal Sistem Informasi & Tata Kelola, Vol. 9, No. 3, hal. 178–192', '10.5123/itlk.2025.055', 'Kajian ini merumuskan kerangka kebijakan, peran, dan mekanisme publikasi data terbuka di tingkat kabupaten. Kerangka diuji melalui studi kasus integrasi data layanan kesehatan dan penduduk.'],
            [2025, 'prosiding', 'Segmentasi Citra Drone untuk Identifikasi Kanal Gambut Kering', ['Dr. Maya Lestari, M.Si.', 'Dr. Ratna Sari, M.Kom.'], 'Konferensi Nasional Teknologi Tropis 2025, hal. 76–83', '10.5123/itlk.2025.067', 'Citra drone resolusi tinggi diproses dengan segmentasi semantik untuk memetakan kanal gambut yang mengering. Peta hasil segmentasi digunakan sebagai dasar penempatan stasiun pemantauan tinggi muka air.'],
            [2025, 'buku', 'Rekayasa Perangkat Lunak Berbasis Proyek: Panduan Praktik Laboratorium', ['Ir. Bagus Pratama, M.T.', 'Dr. Ratna Sari, M.Kom.'], 'Penerbit ITLK Press, Pontianak', 'ISBN 978-623-8104-18-9', 'Panduan praktikum ini menyusun alur pengembangan perangkat lunak dari analisis kebutuhan hingga pengujian otomatis. Setiap modul disertai studi kasus proyek nyata dan rubrik penilaian berbasis kompetensi.'],
            [2025, 'jurnal', 'Optimasi Penempatan Node Komputasi Tepi pada Jaringan Sensor Lingkungan', ['Dr. Ratna Sari, M.Kom.'], 'Jurnal Nasional Teknik Informatika & Sistem Cerdas, Vol. 11, No. 4, hal. 305–318', '10.5123/itlk.2025.019', 'Penempatan node komputasi tepi dioptimalkan dengan mempertimbangkan cakupan radio, konsumsi daya, dan beban agregasi data. Algoritma yang diusulkan mengurangi jumlah node aktif hingga 22 persen pada topologi uji.'],
            [2024, 'jurnal', 'Analisis Stabilitas Timbunan pada Tanah Lempung Lunak Wilayah Pesisir', ['Prof. Dr. Ir. Bambang Kusuma, M.T.'], 'Jurnal Teknik Sipil & Lingkungan Tropis, Vol. 13, No. 2, hal. 97–110', '10.5123/itlk.2024.044', 'Analisis numerik dan pemantauan lapangan dilakukan untuk mengevaluasi penurunan konsolidasi timbunan jalan di atas lempung lunak. Rekomendasi bertahap diberikan untuk mengendalikan laju penurunan selama masa konstruksi.'],
            [2024, 'prosiding', 'Sistem Pendeteksi Anomali Konsumsi Energi Gedung Kampus Menggunakan Autoencoder', ['Dr. Aditya Nugraha, S.T., M.Eng.', 'Dr. Hendro Wibowo, M.T.'], 'Konferensi Nasional Energi Berkelanjutan 2024, hal. 134–141', '10.5123/itlk.2024.061', 'Model autoencoder dilatih pada profil konsumsi listrik normal gedung kampus untuk mendeteksi penyimpangan operasional. Sistem berhasil mengidentifikasi kebocoran energi pada sistem pendingin ruangan lebih awal.'],
            [2024, 'tesis', 'Sistem Rekomendasi Topik Riset Berbasis Graph Embedding untuk Pascasarjana', ['Dr. Maya Lestari, M.Si.', 'Dr. Hendro Wibowo, M.T.'], 'Tesis Magister Sains Data Terapan ITLK', '10.5123/itlk.2024.072', 'Jaringan kolaborasi penulis dan kata kunci publikasi direpresentasikan sebagai graf untuk menghasilkan rekomendasi topik riset. Evaluasi menunjukkan relevansi yang lebih tinggi dibandingkan pendekatan berbasis kata kunci tunggal.'],
            [2026, 'jurnal', 'Integrasi Mikrogrid Surya dan Baterai untuk Ketahanan Energi Laboratorium Riset', ['Dr. Aditya Nugraha, S.T., M.Eng.', 'Prof. Dr. Ir. Bambang Kusuma, M.T.'], 'Jurnal Energi Terbarukan Khatulistiwa, Vol. 5, No. 2, hal. 63–77', '10.5123/itlk.2026.041', 'Studi ini mengevaluasi strategi penjadwalan pengisian dan pelepasan baterai pada mikrogrid laboratorium. Hasil pengujian menunjukkan peningkatan ketahanan pasokan listrik saat gangguan jaringan utilitas.'],
            [2024, 'prosiding', 'Penerapan Prinsip Privasi Berbasis Desain pada Portal Layanan Akademik', ['Dr. Hendro Wibowo, M.T.', 'Ir. Bagus Pratama, M.T.'], 'Konferensi Keamanan Informasi Indonesia 2024, hal. 58–65', '10.5123/itlk.2024.095', 'Prinsip privacy by design diterapkan pada perancangan portal akademik melalui minimasi data dan kontrol akses berbasis peran. Audit desain menunjukkan penurunan paparan data pribadi pada antarmuka publik.'],
        ];

        foreach ($publications as [$year, $type, $title, $authors, $venue, $identifier, $abstract]) {
            $publication = Publication::create([
                'title' => $title,
                'slug' => Str::slug($title),
                'abstract' => $abstract,
                'year' => $year,
                'type' => $type,
                'venue' => $venue,
                'doi' => $identifier,
                'is_published' => true,
            ]);

            foreach ($authors as $order => $author) {
                $publication->researchers()->attach($researchers[$author], ['author_order' => $order + 1]);
            }
        }

        News::create([
            'title' => 'Tim Robotika ITLK Raih Hibah Riset AI Nasional 2026',
            'slug' => 'tim-robotika-itlk-raih-hibah-riset-ai-nasional-2026',
            'category' => 'Riset & Inovasi',
            'body' => "Tim peneliti lintas program studi Institut Teknologi Lentera Khatulistiwa resmi menerima hibah kompetitif nasional tahun 2026 untuk pengembangan sistem pemantauan dini kebakaran lahan gambut berbasis drone otonom dan visi komputer.\n\nProyek yang dipimpin oleh Dr. Ratna Sari, M.Kom. ini melibatkan enam mahasiswa tingkat akhir dari Teknik Informatika dan Teknik Elektro. Prototipe akan diuji coba di tiga kawasan konservasi Kalimantan Barat mulai kuartal pertama 2027.",
            'image' => 'images/news_ai_lab.jpg',
            'published_at' => '2026-12-20 09:00:00',
        ]);

        News::create([
            'title' => 'Kampus Hijau: Mikrogrid Surya Pasok 40% Listrik Gedung Teknik',
            'slug' => 'kampus-hijau-mikrogrid-surya-pasok-40-persen-listrik-gedung-teknik',
            'category' => 'Energi Bersih',
            'body' => "Proyek percontohan energi terbarukan milik Program Studi Teknik Elektro & Energi resmi beroperasi penuh sebagai laboratorium hidup mahasiswa.\n\nSistem mikrogrid yang terhubung dengan baterai penyimpanan ini memasok 40 persen kebutuhan listrik Gedung Teknik dan menjadi media pembelajaran langsung bagi mahasiswa dalam pengelolaan energi berkelanjutan.",
            'image' => 'images/news_solar.jpg',
            'published_at' => '2026-12-15 10:00:00',
        ]);

        News::create([
            'title' => 'ITLK Gelar Konferensi Nasional Teknologi Tropis 2026',
            'slug' => 'itlk-gelar-konferensi-nasional-teknologi-tropis-2026',
            'category' => 'Akademik',
            'body' => "Institut Teknologi Lentera Khatulistiwa menyelenggarakan Konferensi Nasional Teknologi Tropis yang mempertemukan peneliti, mahasiswa, dan mitra industri untuk membahas inovasi teknologi yang relevan dengan wilayah khatulistiwa.\n\nKegiatan ini menghadirkan sesi poster, presentasi makalah terpilih, serta lokakarya kolaborasi riset lintas perguruan tinggi.",
            'image' => 'images/hero_campus.jpg',
            'published_at' => '2026-12-10 08:30:00',
        ]);

        $announcements = [
            ['Jadwal Registrasi Ulang Semester Genap 2026/2027', 'Penting', 'Batas akhir pengisian KRS mahasiswa aktif hingga 15 Januari 2027 melalui portal SIAKAD.', '2026-12-21 08:00:00'],
            ['Pembukaan Beasiswa Riset Pascasarjana Lentera', 'Beasiswa', 'Pendaftaran berkas dibuka untuk kandidat S2 Sains Data & Teknologi Industri dengan kuota 20 penerima.', '2026-12-18 08:00:00'],
            ['Call for Papers: Konferensi Nasional Teknologi Tropis', 'Seminar', 'Pengumpulan abstrak diperpanjang sampai 30 Januari 2027.', '2026-12-12 08:00:00'],
        ];

        foreach ($announcements as [$title, $category, $body, $publishedAt]) {
            Announcement::create([
                'title' => $title,
                'category' => $category,
                'body' => $body,
                'published_at' => $publishedAt,
            ]);
        }

        $facilities = [
            ['Perpustakaan Digital', 'Akses 45.000+ jurnal ilmiah & ruang kolaborasi 24 jam.', null, 'local_library'],
            ['Klaster Komputasi AI', 'Server GPU berkecepatan tinggi untuk riset deep learning.', null, 'memory'],
            ['Lab Mikrogrid Surya', 'Pengujian panel fotovoltaik dan penyimpanan energi baterai.', null, 'solar_power'],
            ['Inkubator Inovasi', 'Ruang purwarupa hardware, printer 3D, dan pendampingan paten.', null, 'precision_manufacturing'],
        ];

        foreach ($facilities as [$name, $description, $image, $icon]) {
            Facility::create(compact('name', 'description', 'image', 'icon'));
        }

        $pages = [
            'sambutan_judul' => 'Membangun Ekosistem Riset yang Berdampak Nyata bagi Masyarakat Nusantara',
            'sambutan' => 'Selamat datang di portal resmi Institut Teknologi Lentera Khatulistiwa. Melalui kolaborasi lintas disiplin antara sivitas akademika, industri, dan pemerintah, kami berkomitmen melahirkan lulusan berintegritas serta karya ilmiah yang menjawab tantangan teknologi di wilayah tropis dan global.',
            'rector_name' => 'Prof. Dr. Ir. Hendra Wijaya, M.Sc.',
            'rector_role' => 'Rektor Institut Teknologi Lentera Khatulistiwa',
            'rector_period' => 'Periode 2024–2028',
            'visi' => 'Menjadi perguruan tinggi teknologi terkemuka di Asia Tenggara yang unggul dalam riset berkelanjutan pada tahun 2035.',
            'visi_sub' => 'Berlandaskan etika ilmiah, inovasi terbuka, dan keberpihakan pada ketahanan lingkungan khatulistiwa.',
            'misi' => implode("\n", [
                'Pendidikan Teknik Adaptif::Menyelenggarakan pembelajaran berbasis proyek dan laboratorium untuk mencetak insinyur yang siap menghadapi transformasi industri.',
                'Riset Ilmiah Bereputasi::Mendorong publikasi jurnal internasional dan paten terapan di bidang AI, energi surya, serta infrastruktur hijau.',
                'Pengabdian & Kemitraan::Menghilirkan teknologi tepat guna bersama pemerintah daerah, UMKM, dan komunitas masyarakat pesisir maupun pedalaman.',
            ]),
        ];

        foreach ($pages as $key => $content) {
            Page::updateOrCreate(['key' => $key], ['content' => $content]);
        }

        $adminPassword = env('ADMIN_PASSWORD');

        if (! filled($adminPassword)) {
            throw new RuntimeException('ADMIN_PASSWORD wajib diisi di .env sebelum menjalankan seeder.');
        }

        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin.lppm@itlk.ac.id')],
            [
                'name' => env('ADMIN_NAME', 'Admin LPPM ITLK'),
                'password' => Hash::make($adminPassword),
            ],
        );
    }
}
