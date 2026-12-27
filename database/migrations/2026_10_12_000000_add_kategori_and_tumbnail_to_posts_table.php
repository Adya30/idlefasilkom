<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Menambahkan kolom yang dipakai model Post tetapi belum ada di database lama.
     * Aman dijalankan di MySQL maupun SQLite.
     */
    public function up(): void
    {
        $tambahKategori = !Schema::hasColumn('posts', 'kategori');
        $tambahTumbnail = !Schema::hasColumn('posts', 'tumbnail');

        if ($tambahKategori || $tambahTumbnail) {
            Schema::table('posts', function (Blueprint $table) use ($tambahKategori, $tambahTumbnail) {
                if ($tambahKategori) {
                    $table->string('kategori')->default('Umum');
                }
                if ($tambahTumbnail) {
                    $table->string('tumbnail')->nullable();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $hapusKategori = Schema::hasColumn('posts', 'kategori');
        $hapusTumbnail = Schema::hasColumn('posts', 'tumbnail');

        if ($hapusKategori || $hapusTumbnail) {
            Schema::table('posts', function (Blueprint $table) use ($hapusKategori, $hapusTumbnail) {
                if ($hapusKategori) {
                    $table->dropColumn('kategori');
                }
                if ($hapusTumbnail) {
                    $table->dropColumn('tumbnail');
                }
            });
        }
    }
};
