<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Indicator;

class CategoryAndIndicatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Kategori: Tata Kelola SPBE & Keamanan Informasi
        $kat1 = Category::create([
            'name' => 'Tata Kelola SPBE & Keamanan Informasi',
            'description' => 'Evaluasi domain infrastruktur dan kepatuhan standar keamanan data OPD',
            'deadline' => now()->addDays(30), // <-- Tambahkan deadline
        ]);

        $kat1->indicators()->createMany([
            [
                'name' => 'Kepatuhan SOP Backup Data',
                'description' => 'Upload bukti log dan jadwal backup server/database bulanan',
                'weight' => 30.00,
            ],
            [
                'name' => 'Penerapan Sertifikat Elektronik (TTE)',
                'description' => 'SK atau laporan pemanfaatan tanda tangan digital tersertifikasi BSrE',
                'weight' => 50.00,
            ],
            [
                'name' => 'Inventarisasi Aset TIK',
                'description' => 'Daftar rekapitulasi perangkat keras dan lisensi software aktif',
                'weight' => 20.00,
            ],
        ]);

        // 2. Kategori: Keterbukaan Informasi Publik (Website OPD)
        $kat2 = Category::create([
            'name' => 'Keterbukaan Informasi Publik (Website OPD)',
            'description' => 'Monitoring pembaruan konten dan kanal aduan masyarakat',
            'deadline' => now()->addDays(45), // <-- Tambahkan deadline
        ]);

        $kat2->indicators()->createMany([
            [
                'name' => 'Update Berkala Berita/Informasi',
                'description' => 'Minimal 2 artikel rilis resmi tiap bulan di portal OPD',
                'weight' => 40.00,
            ],
            [
                'name' => 'Penyediaan Menu PPID & Dokumen DIP',
                'description' => 'Ketersediaan dokumen informasi publik berkala',
                'weight' => 60.00,
            ],
        ]);

        // 3. Kategori: Integrasi Layanan Publik & Aplikasi
        $kat3 = Category::create([
            'name' => 'Integrasi Layanan Publik & Interoperabilitas',
            'description' => 'Penilaian integrasi sistem informasi OPD dengan portal satu data Pemkab',
            'deadline' => now()->addDays(60), // <-- Tambahkan deadline
        ]);

        $kat3->indicators()->createMany([
            [
                'name' => 'Pemanfaatan API Satu Data',
                'description' => 'Bukti endpoint API aktif dan terhubung ke data warehouse Pemkab',
                'weight' => 50.00,
            ],
            [
                'name' => 'Kepatuhan Domain Resmi (go.id)',
                'description' => 'Seluruh sub-layanan wajib menggunakan subdomain banyumaskab.go.id dengan sertifikat SSL valid',
                'weight' => 50.00,
            ],
        ]);
    }
}