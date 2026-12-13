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
        Schema::table('approval_histories', function (Blueprint $table) {
            // Tambah kolom komentar revisi dan tanggapan hima
            $table->text('komentar_revisi')
                  ->nullable()
                  ->after('comment')
                  ->comment('Komentar revisi dari approver');
                  
            $table->text('tanggapan_hima')
                  ->nullable()
                  ->after('komentar_revisi')
                  ->comment('Tanggapan dari Hima terhadap revisi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('approval_histories', function (Blueprint $table) {
            $table->dropColumn(['komentar_revisi', 'tanggapan_hima']);
        });
    }
};
