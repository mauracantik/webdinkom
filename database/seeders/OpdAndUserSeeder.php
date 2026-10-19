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

        // 2. Daftar Resmi OPD Kabupaten Banyumas
        $daftarOpd = [
            [
                'kode'     => 'SETDA',
                'nama'     => 'SEKRETARIAT DAERAH KAB. BANYUMAS',
                'kategori' => 'Sekretariat',
                'website'  => 'https://banyumaskab.go.id',
            ],
            [
                'kode'     => 'SETWAN',
                'nama'     => 'SEKRETARIAT DPRD KAB. BANYUMAS',
                'kategori' => 'Sekretariat',
                'website'  => 'https://setwan.banyumaskab.go.id',
            ],
            [
                'kode'     => 'INSPEKTORAT',
                'nama'     => 'INSPEKTORAT DAERAH KABUPATEN BANYUMAS',
                'kategori' => 'Badan',
                'website'  => 'https://inspektorat.banyumaskab.go.id',
            ],
            [
                'kode'     => 'BKPSDM',
                'nama'     => 'BADAN KEPEGAWAIAN PENGEMBANGAN SDM KAB. BANYUMAS',
                'kategori' => 'Badan',
                'website'  => 'https://bkpsdm.banyumaskab.go.id',
            ],
            [
                'kode'     => 'BAKESBANGPOL',
                'nama'     => 'BADAN KESATUAN BANGSA DAN POLITIK KAB. BANYUMAS',
                'kategori' => 'Badan',
                'website'  => 'https://kesbangpol.banyumaskab.go.id',
            ],
            [
                'kode'     => 'BKAD',
                'nama'     => 'BADAN KEUANGAN DAN ASET DAERAH KAB. BANYUMAS',
                'kategori' => 'Badan',
                'website'  => 'https://bkad.banyumaskab.go.id',
            ],
            [
                'kode'     => 'BPBD',
                'nama'     => 'BADAN PENANGGULANGAN BENCANA DAERAH KAB. BANYUMAS',
                'kategori' => 'Badan',
                'website'  => 'https://bpbd.banyumaskab.go.id',
            ],
            [
                'kode'     => 'BAPENDA',
                'nama'     => 'BADAN PENDAPATAN DAERAH KAB. BANYUMAS',
                'kategori' => 'Badan',
                'website'  => 'https://bapenda.banyumaskab.go.id',
            ],
            [
                'kode'     => 'BAPPEDALITBANG',
                'nama'     => 'BADAN PERENCANAAN PEMBANGUNAN, PENELITIAN DAN PENGEMBANGAN DAERAH KAB. BANYUMAS',
                'kategori' => 'Badan',
                'website'  => 'https://bappedalitbang.banyumaskab.go.id',
            ],
            [
                'kode'     => 'DINARPUS',
                'nama'     => 'DINAS ARSIP DAN PERPUSTAKAAN KAB. BANYUMAS',
                'kategori' => 'Dinas',
                'website'  => 'https://dinarpus.banyumaskab.go.id',
            ],
            [
                'kode'     => 'DUKCAPIL',
                'nama'     => 'DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL KAB. BANYUMAS',
                'kategori' => 'Dinas',
                'website'  => 'https://dindukcapil.banyumaskab.go.id',
            ],
            [
                'kode'     => 'DINKES',
                'nama'     => 'DINAS KESEHATAN KAB. BANYUMAS',
                'kategori' => 'Dinas',
                'website'  => 'https://dinkes.banyumaskab.go.id',
            ],
            [
                'kode'     => 'DINKOMINFO',
                'nama'     => 'DINAS KOMUNIKASI DAN INFORMATIKA KAB. BANYUMAS',
                'kategori' => 'Dinas',
                'website'  => 'https://dinkominfo.banyumaskab.go.id',
            ],
            [
                'kode'     => 'DLH',
                'nama'     => 'DINAS LINGKUNGAN HIDUP KAB. BANYUMAS',
                'kategori' => 'Dinas',
                'website'  => 'https://dlh.banyumaskab.go.id',
            ],
            [
                'kode'     => 'DPU',
                'nama'     => 'DINAS PEKERJAAN UMUM KAB. BANYUMAS',
                'kategori' => 'Dinas',
                'website'  => 'https://dpu.banyumaskab.go.id',
            ],
            [
                'kode'     => 'DINPORABUDPAR',
                'nama'     => 'DINAS PEMUDA, OLAH RAGA, KEBUDAYAAN DAN PARIWISATA KAB. BANYUMAS',
                'kategori' => 'Dinas',
                'website'  => 'https://dinporabudpar.banyumaskab.go.id',
            ],
            [
                'kode'     => 'DPMPTSP',
                'nama'     => 'DINAS PENANAMAN MODAL DAN PELAYANAN TERPADU SATU PINTU KAB. BANYUMAS',
                'kategori' => 'Dinas',
                'website'  => 'https://dpmptsp.banyumaskab.go.id',
            ],
            [
                'kode'     => 'DINDIK',
                'nama'     => 'DINAS PENDIDIKAN KAB. BANYUMAS',
                'kategori' => 'Dinas',
                'website'  => 'https://dindik.banyumaskab.go.id',
            ],
            [
                'kode'     => 'DPPKBP3A',
                'nama'     => 'DINAS PENGENDALIAN PENDUDUK DAN KB, PP DAN PA KAB. BANYUMAS',
                'kategori' => 'Dinas',
                'website'  => 'https://dppkbp3a.banyumaskab.go.id',
            ],
            [
                'kode'     => 'DISHUB',
                'nama'     => 'DINAS PERHUBUNGAN KAB. BANYUMAS',
                'kategori' => 'Dinas',
                'website'  => 'https://dinhub.banyumaskab.go.id',
            ],
            [
                'kode'     => 'DINKANNAK',
                'nama'     => 'DINAS PERIKANAN DAN PETERNAKAN KAB. BANYUMAS',
                'kategori' => 'Dinas',
                'website'  => 'https://dinkannak.banyumaskab.go.id',
            ],
            [
                'kode'     => 'DINPERINDAG',
                'nama'     => 'DINAS PERINDUSTRIAN DAN PERDAGANGAN KAB. BANYUMAS',
                'kategori' => 'Dinas',
                'website'  => 'https://dinperindag.banyumaskab.go.id',
            ],
            [
                'kode'     => 'DINPERTANKP',
                'nama'     => 'DINAS PERTANIAN DAN KETAHANAN PANGAN KAB. BANYUMAS',
                'kategori' => 'Dinas',
                'website'  => 'https://dinpertankp.banyumaskab.go.id',
            ],
            [
                'kode'     => 'DINPERKIM',
                'nama'     => 'DINAS PERUMAHAN DAN KAWASAN PERMUKIMAN KAB. BANYUMAS',
                'kategori' => 'Dinas',
                'website'  => 'https://dinperkim.banyumaskab.go.id',
            ],
            [
                'kode'     => 'DINSOSPERMASDES',
                'nama'     => 'DINAS SOSIAL DAN PEMBERDAYAAN MASYARAKAT DAN DESA KAB. BANYUMAS',
                'kategori' => 'Dinas',
                'website'  => 'https://dinsospermasdes.banyumaskab.go.id',
            ],
            [
                'kode'     => 'DINNAKERKOPUKM',
                'nama'     => 'DINAS TENAGA KERJA, KOPERASI DAN USAHA KECIL DAN MENENGAH KAB. BANYUMAS',
                'kategori' => 'Dinas',
                'website'  => 'https://dinnakerkopukm.banyumaskab.go.id',
            ],
            [
                'kode'     => 'SATPOLPP',
                'nama'     => 'SATUAN POLISI PAMONG PRAJA KAB. BANYUMAS',
                'kategori' => 'Satuan',
                'website'  => 'https://satpolpp.banyumaskab.go.id',
            ],
            [
                'kode'     => 'RSUD_AJIBARANG',
                'nama'     => 'RUMAH SAKIT UMUM DAERAH AJIBARANG',
                'kategori' => 'RSUD',
                'website'  => 'https://rsudajibarang.banyumaskab.go.id',
            ],
            [
                'kode'     => 'RSUD_BMS',
                'nama'     => 'RUMAH SAKIT UMUM DAERAH BANYUMAS',
                'kategori' => 'RSUD',
                'website'  => 'https://rsudbms.banyumaskab.go.id',
            ],
        ];

        foreach ($daftarOpd as $data) {
            $opd = Opd::updateOrCreate(
                ['kode_opd' => $data['kode']],
                [
                    'nama_opd' => $data['nama'],
                    'kategori' => $data['kategori'],
                    'website'  => $data['website'],
                    'medsos'   => null,
                    'kontak'   => null,
                    'email'    => Str::lower($data['kode']) . '@banyumaskab.go.id',
                ]
            );

            // Format username: opd_kode (huruf kecil)
            $username = 'opd_' . Str::lower($data['kode']);
            $defaultPassword = Str::lower($data['kode']) . '123#';

            User::updateOrCreate(
                ['username' => $username],
                [
                    'name'           => 'Admin ' . $data['nama'],
                    'password'       => Hash::make($defaultPassword),
                    'plain_password' => $defaultPassword,
                    'role'           => 'opd',
                    'opd_id'         => $opd->id,
                ]
            );
        }
    }
}