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
        Schema::table('kegiatans', function (Blueprint $table) {
            // Tambah field anggaran setelah jenis_pendanaan_id
            $table->decimal('total_dana_diajukan', 15, 2)
                  ->nullable()
                  ->after('jenis_pendanaan_id')
                  ->comment('Total dana yang diajukan untuk kegiatan');
                  
            $table->text('catatan_anggaran')
                  ->nullable()
                  ->after('total_dana_diajukan')
                  ->comment('Catatan atau penjelasan terkait anggaran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kegiatans', function (Blueprint $table) {
            $table->dropColumn(['total_dana_diajukan', 'catatan_anggaran']);
        });
    }
};
