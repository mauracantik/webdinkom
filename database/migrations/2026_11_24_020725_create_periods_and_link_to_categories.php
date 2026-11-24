<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('periods')) {
            Schema::create('periods', function (Blueprint $table) {
                $table->id();
                $table->year('year')->unique();
                $table->string('name');
                $table->boolean('is_active')->default(false);
                $table->timestamps();
            });
        }

        $defaultPeriod = DB::table('periods')->where('year', 2026)->first();
        if (!$defaultPeriod) {
            $defaultPeriodId = DB::table('periods')->insertGetId([
                'year'       => 2026,
                'name'       => 'Periode Penilaian Tahun 2026',
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $defaultPeriodId = $defaultPeriod->id;
        }

        if (!Schema::hasColumn('categories', 'period_id')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->foreignId('period_id')->nullable()->after('id')->constrained('periods')->cascadeOnDelete();
            });
        }

        DB::table('categories')->whereNull('period_id')->update([
            'period_id' => $defaultPeriodId,
        ]);
    }

    public function down(): void
    {
        if (Schema::hasColumn('categories', 'period_id')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->dropForeign(['period_id']);
                $table->dropColumn('period_id');
            });
        }
        Schema::dropIfExists('periods');
    }
};