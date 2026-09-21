<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            // Bobot nilai dalam persen (misal: 25.50)
            $table->decimal('weight', 5, 2)->default(0.00);
            // Menentukan apakah kategori ini menyumbang skor peringkat atau hanya kelengkapan berkas
            $table->boolean('is_scored')->default(true);
            $table->dateTime('deadline');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};