<?php

namespace Database\Seeders;

use App\Models\Opd;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OpdAndUserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Master Admin (Dinkominfo)
        User::updateOrCreate(
            ['username' => 'admin_dinkom'],
            [
                'name'           => 'Master Admin Dinkominfo',
                'password'       => Hash::make('admin123'),
                'plain_password' => 'admin123',
                'role'           => 'master_admin',
                'opd_id'         => null,
            ]
        );

        // 2. Daftar OPD Contoh (Bisa disesuaikan dengan daftar resmi daerah kamu)
        $daftarOpd = [
            ['kode' => 'SETDA', 'nama' => 'Sekretariat Daerah'],
            ['kode' => 'SETWAN', 'nama' => 'Sekretariat DPRD'],
            ['kode' => 'INSPEKTORAT', 'nama' => 'Inspektorat Daerah'],
            ['kode' => 'DINKES', 'nama' => 'Dinas Kesehatan'],
            ['kode' => 'DINDIKBUD', 'nama' => 'Dinas Pendidikan dan Kebudayaan'],
            ['kode' => 'DPUPR', 'nama' => 'Dinas Pekerjaan Umum dan Penataan Ruang'],
            ['kode' => 'DINSOS', 'nama' => 'Dinas Sosial, Pengendalian Penduduk dan KB'],
            ['kode' => 'DINTANGKAB', 'nama' => 'Dinas Tenaga Kerja'],
            ['kode' => 'DINPERINDAG', 'nama' => 'Dinas Perindustrian dan Perdagangan'],
            ['kode' => 'DINKOPUKM', 'nama' => 'Dinas Koperasi dan UKM'],
            ['kode' => 'DINPORAPAR', 'nama' => 'Dinas Pemuda, Olahraga dan Pariwisata'],
            ['kode' => 'DLH', 'nama' => 'Dinas Lingkungan Hidup'],
            ['kode' => 'DUKCAPIL', 'nama' => 'Dinas Kependudukan dan Pencatatan Sipil'],
            ['kode' => 'DINKOMINFO', 'nama' => 'Dinas Komunikasi dan Informatika'],
            ['kode' => 'DISHUB', 'nama' => 'Dinas Perhubungan'],
            ['kode' => 'DISTAN', 'nama' => 'Dinas Pertanian'],
            ['kode' => 'DKPP', 'nama' => 'Dinas Ketahanan Pangan dan Perikanan'],
            ['kode' => 'DPMPTSP', 'nama' => 'Dinas Penanaman Modal dan PTSP'],
            ['kode' => 'DINARPUS', 'nama' => 'Dinas Kearsipan dan Perpustakaan'],
            ['kode' => 'SATPOLPP', 'nama' => 'Satuan Polisi Pamong Praja'],
            ['kode' => 'BAPELITBANGDA', 'nama' => 'Badan Perencanaan Pembangunan Daerah'],
            ['kode' => 'BKPSDM', 'nama' => 'Badan Kepegawaian dan Pengembangan SDM'],
            ['kode' => 'BPKAD', 'nama' => 'Badan Pengelolaan Keuangan dan Aset Daerah'],
            ['kode' => 'BAPENDA', 'nama' => 'Badan Pendapatan Daerah'],
            ['kode' => 'BPBD', 'nama' => 'Badan Penanggulangan Bencana Daerah'],
            ['kode' => 'BAKESBANGPOL', 'nama' => 'Badan Kesatuan Bangsa dan Politik'],
            ['kode' => 'RSUD_GOETENG', 'nama' => 'RSUD dr. R. Goeteng Taroenadibrata'],
            ['kode' => 'RSUD_PBNG', 'nama' => 'RSUD Panti Nugroho'],
            ['kode' => 'KEC_KOTA', 'nama' => 'Kecamatan Kota'],
            ['kode' => 'KEC_BOBOTSARI', 'nama' => 'Kecamatan Bobotsari'],
            ['kode' => 'KEC_BUKATEJA', 'nama' => 'Kecamatan Bukateja'],
            ['kode' => 'KEC_REMBANG', 'nama' => 'Kecamatan Rembang'],
            ['kode' => 'KEC_KALIGONDANG', 'nama' => 'Kecamatan Kaligondang'],
        ];

        foreach ($daftarOpd as $data) {
            $opd = Opd::updateOrCreate(
                ['kode_opd' => $data['kode']],
                ['nama_opd' => $data['nama']]
            );

            // Format username: opd_kode (huruf kecil)
            $username = 'opd_' . Str::lower($data['kode']);
            $defaultPassword = Str::lower($data['kode']) . '123#';

            User::updateOrCreate(
                ['username' => $username],
                [
                    'name'           => 'Admin ' . $data['nama'],
                    'password'       => Hash::make($defaultPassword),
                    'plain_password' => $defaultPassword, // Master admin bisa melihat/rekap kredensial ini
                    'role'           => 'opd',
                    'opd_id'         => $opd->id,
                ]
            );
        }
    }
}