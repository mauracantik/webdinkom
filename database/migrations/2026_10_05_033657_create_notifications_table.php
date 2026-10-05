<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            // Menghubungkan notifikasi ke akun penerima (user OPD)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('title'); // Judul notifikasi (misal: "Pengumuman Baru", "Kategori Baru")
            $table->text('message'); // Rincian pesan/isi ringkas
            $table->string('url')->nullable(); // Tautan jika notif diklik (opsional)
            $table->boolean('is_read')->default(false); // Penanda sudah dibaca atau belum
            $table->timestamps();
        });
    }
    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
