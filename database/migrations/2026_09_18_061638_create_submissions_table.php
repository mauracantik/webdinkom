<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('opd_id')->constrained()->cascadeOnDelete();
    $table->foreignId('indicator_id')->constrained()->cascadeOnDelete(); // Mengarah ke indikator
    $table->text('file_link'); // Link Google Drive / berkas bukti
    $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
    $table->text('rejection_reason')->nullable();
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};