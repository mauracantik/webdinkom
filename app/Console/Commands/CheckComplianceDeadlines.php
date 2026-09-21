<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\ComplianceNotification;
use App\Models\Opd;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CheckComplianceDeadlines extends Command
{
    protected $signature = 'compliance:check-deadlines';
    protected $description = 'Cek tenggat pengumpulan berkas kategori dan kirim notifikasi H-3, H-2, serta Hari-H ke OPD';

    public function handle()
    {
        $today = Carbon::today();
        $this->info('Memulai pengecekan tenggat kepatuhan berkas OPD...');

        // Ambil data aktif yang memiliki deadline
        $categories = Category::where('is_active', true)
            ->whereNotNull('deadline')
            ->get();

        $allOpds = Opd::all();

        foreach ($categories as $category) {
            $deadline = Carbon::parse($category->deadline)->startOfDay();
            $diffInDays = (int) $today->diffInDays($deadline, false);

            $type = null;
            $pesanTenggat = '';

            if ($diffInDays === 3) {
                $type = 'h_minus_3';
                $pesanTenggat = "Pengingat: Tenggat pengumpulan berkas '{$category->name}' tersisa 3 hari lagi (Batas: {$deadline->format('d M Y')}).";
            } elseif ($diffInDays === 2) {
                $type = 'h_minus_2';
                $pesanTenggat = "Peringatan: Tenggat pengumpulan berkas '{$category->name}' tersisa 2 hari lagi!";
            } elseif ($diffInDays === 0) {
                $type = 'h_day';
                $pesanTenggat = "PENTING: Hari ini adalah hari terakhir pengumpulan berkas '{$category->name}'. Harap segera kirim link bukti sebelum sistem ditutup.";
            }

            if ($type) {
                foreach ($allOpds as $opd) {
                    $hasSubmitted = $opd->submissions()
                        ->where('category_id', $category->id)
                        ->exists();

                    if (!$hasSubmitted) {
                        ComplianceNotification::firstOrCreate(
                            [
                                'opd_id'      => $opd->id,
                                'category_id' => $category->id,
                                'type'        => $type,
                            ],
                            [
                                'message' => $pesanTenggat,
                                'is_read' => false,
                            ]
                        );
                    }
                }
            }
        }

        $this->info('Pengecekan selesai. Notifikasi berhasil di-generate untuk OPD terkait.');
        return Command::SUCCESS;
    }
}