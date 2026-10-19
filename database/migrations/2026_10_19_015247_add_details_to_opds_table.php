<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('opds', function (Blueprint $table) {
            $table->string('kategori')->default('Dinas')->after('nama_opd');
            $table->string('website')->nullable()->after('kategori');
            $table->string('medsos')->nullable()->after('website');
            $table->string('kontak')->nullable()->after('medsos');
            $table->string('email')->nullable()->after('kontak');
        });
    }

    public function down(): void
    {
        Schema::table('opds', function (Blueprint $table) {
            $table->dropColumn(['kategori', 'website', 'medsos', 'kontak', 'email']);
        });
    }
};