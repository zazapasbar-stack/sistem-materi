<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\KuisSoal;
use App\Models\MataPelajaran;
use App\Models\Materi;
use App\Models\Pengumuman;
use App\Models\User;
use App\Support\FeatureSchema;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AdminSeeder::class);

        $guru = User::updateOrCreate(
            ['email' => 'guru@materi.test'],
            [
                'name' => 'Budi Santoso, S.Pd.',
                'password' => Hash::make('Guru12345!'),
                'role' => 'guru',
            ]
        );

        User::updateOrCreate(
            ['email' => 'siswa@materi.test'],
            [
                'name' => 'Aulia Rahman',
                'password' => Hash::make('Siswa12345!'),
                'role' => 'siswa',
            ]
        );

        $mapelWeb = MataPelajaran::firstOrCreate(
            ['nama_mapel' => 'Pemrograman Web'],
            ['deskripsi' => 'HTML, CSS, JavaScript, PHP, dan pengembangan aplikasi web modern.']
        );

        $mapelBasisData = MataPelajaran::firstOrCreate(
            ['nama_mapel' => 'Basis Data'],
            ['deskripsi' => 'Perancangan ERD, normalisasi, dan bahasa query SQL relasional.']
        );

        $mapelJaringan = MataPelajaran::firstOrCreate(
            ['nama_mapel' => 'Jaringan Komputer'],
            ['deskripsi' => 'Konsep TCP/IP, routing, switching, dan keamanan jaringan.']
        );

        $katModul = Kategori::firstOrCreate(
            ['nama_kategori' => 'Modul Praktikum'],
            ['deskripsi' => 'Panduan langkah demi langkah kegiatan praktikum.']
        );

        $katSlide = Kategori::firstOrCreate(
            ['nama_kategori' => 'Slide Presentasi'],
            ['deskripsi' => 'Materi paparan ringkas untuk pembahasan kelas.']
        );

        $katRangkuman = Kategori::firstOrCreate(
            ['nama_kategori' => 'Rangkuman Teori'],
            ['deskripsi' => 'Intisari konsep utama dan referensi cepat ujian.']
        );

        $materi1 = Materi::firstOrCreate(
            ['judul' => 'Fundamental HTML5 & Semantic Layout'],
            [
                'user_id' => $guru->id,
                'mapel_id' => $mapelWeb->id,
                'kategori_id' => $katModul->id,
                'deskripsi' => "Mempelajari struktur dasar dokumen HTML5, elemen semantik seperti <header>, <nav>, <main>, <article>, dan praktik terbaik aksesibilitas web.",
            ]
        );

        $materi2 = Materi::firstOrCreate(
            ['judul' => 'Normalisasi Basis Data Relasional (1NF - 3NF)'],
            [
                'user_id' => $guru->id,
                'mapel_id' => $mapelBasisData->id,
                'kategori_id' => $katRangkuman->id,
                'deskripsi' => "Pembahasan cara menghilangkan redundansi data melalui tahapan 1NF, 2NF, dan 3NF beserta studi kasus sistem informasi akademik.",
            ]
        );

        $materi3 = Materi::firstOrCreate(
            ['judul' => 'Pengenalan Model OSI 7 Layer & TCP/IP'],
            [
                'user_id' => $guru->id,
                'mapel_id' => $mapelJaringan->id,
                'kategori_id' => $katSlide->id,
                'deskripsi' => "Memahami fungsi masing-masing lapisan OSI dari Physical hingga Application serta perbandingannya dengan arsitektur TCP/IP.",
            ]
        );

        if (FeatureSchema::hasTable('pengumumans')) {
            Pengumuman::firstOrCreate(
                ['judul' => 'Selamat Datang di Portal EduMateri Semester Baru'],
                [
                    'user_id' => $guru->id,
                    'isi' => 'Seluruh siswa diharapkan mengakses katalog materi setiap minggu, mengerjakan latihan kuis interaktif di bagian bawah materi, dan menandai materi yang sudah selesai dipelajari.',
                    'tipe' => 'penting',
                    'target_role' => 'semua',
                    'is_pinned' => true,
                ]
            );
        }

        if (FeatureSchema::hasTable('kuis_soals') && $materi1->kuisSoals()->count() === 0) {
            KuisSoal::create([
                'materi_id' => $materi1->id,
                'pertanyaan' => 'Elemen HTML5 mana yang paling tepat digunakan untuk membungkus menu navigasi utama?',
                'opsi_a' => '<section>',
                'opsi_b' => '<nav>',
                'opsi_c' => '<aside>',
                'opsi_d' => '<footer>',
                'jawaban_benar' => 'B',
                'pembahasan' => 'Elemen <nav> dirancang khusus untuk kelompok tautan navigasi utama halaman.',
            ]);

            KuisSoal::create([
                'materi_id' => $materi1->id,
                'pertanyaan' => 'Atribut apa pada elemen <img> yang berfungsi menampilkan teks alternatif saat gambar gagal dimuat?',
                'opsi_a' => 'title',
                'opsi_b' => 'src',
                'opsi_c' => 'alt',
                'opsi_d' => 'caption',
                'jawaban_benar' => 'C',
                'pembahasan' => 'Atribut alt penting untuk aksesibilitas screen reader dan fallback saat gambar tidak tersedia.',
            ]);

            KuisSoal::create([
                'materi_id' => $materi2->id,
                'pertanyaan' => 'Syarat utama agar sebuah tabel memenuhi Bentuk Normal Pertama (1NF) adalah?',
                'opsi_a' => 'Setiap kolom bernilai atomik (tidak ada nilai ganda/berulang)',
                'opsi_b' => 'Memiliki minimal 3 foreign key',
                'opsi_c' => 'Semua kolom harus bertipe VARCHAR',
                'opsi_d' => 'Tidak boleh memiliki primary key',
                'jawaban_benar' => 'A',
                'pembahasan' => '1NF mengharuskan setiap sel tabel hanya menyimpan satu nilai tunggal (atomik).',
            ]);
        }
    }
}
