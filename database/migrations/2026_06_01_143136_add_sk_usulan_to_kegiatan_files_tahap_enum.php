<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tambah 'sk_usulan' ke enum tahap
        // Urutan: proposal, pendanaan, laporan, sk_usulan
        DB::statement("ALTER TABLE `kegiatan_files` MODIFY COLUMN `tahap` ENUM('proposal', 'pendanaan', 'laporan', 'sk_usulan') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Hapus 'sk_usulan' dari enum (rollback ke original)
        DB::statement("ALTER TABLE `kegiatan_files` MODIFY COLUMN `tahap` ENUM('proposal', 'pendanaan', 'laporan') NOT NULL");
    }
};
