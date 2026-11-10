<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Indicator;
use Carbon\Carbon;

class CategoryAndIndicatorSeeder extends Seeder
{
    public function run(): void
    {
        $deadline = Carbon::now()->addMonths(2);

        // Kategori 1: Informasi Berkala (Total 30 Poin)
        $kat1 = Category::updateOrCreate(
            ['name' => 'Informasi Berkala'],
            [
                'description' => 'Informasi yang wajib diperbarui dan diumumkan secara berkala oleh Badan Publik.',
                'weight'      => 0.00,
                'is_scored'   => true,
                'deadline'    => $deadline,
                'is_active'   => true,
            ]
        );

        $indicatorsKat1 = [
            ['name' => 'Rencana Kerja & Anggaran (RKA/DPA)', 'weight' => 10.00, 'description' => 'Dokumen DPA murni / perubahan tahun anggaran berjalan.'],
            ['name' => 'Laporan Realisasi Anggaran (LRA)', 'weight' => 10.00, 'description' => 'Laporan realisasi fisik dan keuangan per semester/triwulan.'],
            ['name' => 'Laporan Kinerja Instansi Pemerintah (LKjIP)', 'weight' => 10.00, 'description' => 'Dokumen evaluasi capaian target kinerja tahunan.'],
        ];

        foreach ($indicatorsKat1 as $ind) {
            Indicator::updateOrCreate(
                ['category_id' => $kat1->id, 'name' => $ind['name']],
                ['description' => $ind['description'], 'weight' => $ind['weight']]
            );
        }

        // Kategori 2: Informasi Setiap Saat & Kelembagaan (Total 35 Poin)
        $kat2 = Category::updateOrCreate(
            ['name' => 'Informasi Wajib Sedia Setiap Saat'],
            [
                'description' => 'Informasi yang harus siap sedia sewaktu-waktu diminta oleh publik atau PPID.',
                'weight'      => 0.00,
                'is_scored'   => true,
                'deadline'    => $deadline,
                'is_active'   => true,
            ]
        );

        $indicatorsKat2 = [
            ['name' => 'Daftar Informasi Publik (DIP)', 'weight' => 10.00, 'description' => 'SK Penetapan DIP tahun berjalan yang telah dimutakhirkan.'],
            ['name' => 'Profil & Struktur Pejabat PPID Pelaksana', 'weight' => 8.00, 'description' => 'SK tim pengelola informasi dan bagan struktur organisasi.'],
            ['name' => 'Standar Operasional Prosedur (SOP) Layanan', 'weight' => 9.00, 'description' => 'SOP permohonan informasi publik dan pengajuan keberatan.'],
            ['name' => 'Rencana Strategis (Renstra)', 'weight' => 8.00, 'description' => 'Dokumen perencanaan jangka menengah (Renstra OPD 5 tahun).'],
        ];

        foreach ($indicatorsKat2 as $ind) {
            Indicator::updateOrCreate(
                ['category_id' => $kat2->id, 'name' => $ind['name']],
                ['description' => $ind['description'], 'weight' => $ind['weight']]
            );
        }

        // Kategori 3: Pengadaan Barang & Jasa (Total 15 Poin)
        $kat3 = Category::updateOrCreate(
            ['name' => 'Pengadaan Barang dan Jasa'],
            [
                'description' => 'Transparansi proses perencanaan dan pengadaan barang/jasa.',
                'weight'      => 0.00,
                'is_scored'   => true,
                'deadline'    => $deadline,
                'is_active'   => true,
            ]
        );

        $indicatorsKat3 = [
            ['name' => 'Rencana Umum Pengadaan (RUP)', 'weight' => 8.00, 'description' => 'Tangkapan layar/tautan pengumuman RUP pada SiRUP LKPP.'],
            ['name' => 'Daftar Paket Kontrak Pengadaan Selesai', 'weight' => 7.00, 'description' => 'Daftar paket pengadaan langsung / lelang tahun berjalan.'],
        ];

        foreach ($indicatorsKat3 as $ind) {
            Indicator::updateOrCreate(
                ['category_id' => $kat3->id, 'name' => $ind['name']],
                ['description' => $ind['description'], 'weight' => $ind['weight']]
            );
        }

        // Kategori 4: Kanal Digital & Tanggapan Aduan (Total 20 Poin)
        $kat4 = Category::updateOrCreate(
            ['name' => 'Pengelolaan Kanal Publik & Aduan'],
            [
                'description' => 'Keaktifan dan keterbukaan informasi pada portal resmi dan media sosial.',
                'weight'      => 0.00,
                'is_scored'   => true,
                'deadline'    => $deadline,
                'is_active'   => true,
            ]
        );

        $indicatorsKat4 = [
            ['name' => 'Pembaruan Informasi Website Resmi', 'weight' => 10.00, 'description' => 'Adanya rilis berita kegiatan dan update dokumen pada portal resmi.'],
            ['name' => 'Layanan Aduan Masyarakat (SP4N Lapor/Medsos)', 'weight' => 10.00, 'description' => 'Publikasi rekap dan respon cepat tindak lanjut aduan publik.'],
        ];

        foreach ($indicatorsKat4 as $ind) {
            Indicator::updateOrCreate(
                ['category_id' => $kat4->id, 'name' => $ind['name']],
                ['description' => $ind['description'], 'weight' => $ind['weight']]
            );
        }
    }
}