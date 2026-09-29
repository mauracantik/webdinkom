<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Buat unique baru dulu, supaya FK opd_id tetap punya index
        Schema::table('submissions', function (Blueprint $table) {
            $table->unique(['opd_id', 'indicator_id'], 'submissions_opd_id_indicator_id_unique');
        });

        // 2. Baru drop yang lama
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropUnique('submissions_opd_id_category_id_unique');
        });
    }

    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->unique(['opd_id', 'category_id'], 'submissions_opd_id_category_id_unique');
        });

        Schema::table('submissions', function (Blueprint $table) {
            $table->dropUnique('submissions_opd_id_indicator_id_unique');
        });
    }
};