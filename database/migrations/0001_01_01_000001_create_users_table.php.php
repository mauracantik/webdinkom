<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique();
            $table->string('password');
            // Field opsional jika master admin perlu melihat password default awal
            $table->string('plain_password')->nullable(); 
            $table->enum('role', ['master_admin', 'opd'])->default('opd');
            $table->foreignId('opd_id')->nullable()->constrained('opds')->nullOnDelete();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};