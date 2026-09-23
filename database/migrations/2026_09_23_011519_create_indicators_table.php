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
    Schema::create('indicators', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')->constrained()->cascadeOnDelete();
        $table->string('name'); // Contoh: Kesucian, Ibadah, Kesopanan
        $table->text('description')->nullable(); // Penjelasan dokumen apa yang harus diupload
        $table->decimal('weight', 5, 2)->unsigned(); // Contoh: 30.00 (artinya 30%)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('indicators');
    }
};
