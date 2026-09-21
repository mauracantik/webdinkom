<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('compliance_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opd_id')->constrained('opds')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->enum('type', ['h_minus_3', 'h_minus_2', 'h_day']);
            $table->string('message');
            $table->boolean('is_read')->default(false);
            $table->timestamp('sent_at')->useCurrent();
            $table->timestamps();

            // Mencegah duplikasi notifikasi pada jenis trigger yang sama
            $table->unique(['opd_id', 'category_id', 'type'], 'opd_cat_notif_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compliance_notifications');
    }
};