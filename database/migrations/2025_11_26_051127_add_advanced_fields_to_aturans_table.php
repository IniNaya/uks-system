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
        Schema::table('aturans', function (Blueprint $table) {
            $table->enum('jenis_aturan', ['tunggal', 'kombinasi', 'rujukan_merah'])->default('tunggal')->after('kode_gejala');
            $table->json('gejala_kombinasi')->nullable()->after('jenis_aturan'); // Array kode gejala untuk kombinasi
            $table->json('kondisi_parameter')->nullable()->after('gejala_kombinasi'); // Parameter vital: suhu, SpO2, nadi, dll
            $table->text('larangan')->nullable()->after('solusi'); // Larangan yang harus dihindari
            $table->text('triage')->nullable()->after('larangan'); // Kategori triage
            $table->text('konteks')->nullable()->after('triage'); // Konteks tambahan (riwayat, lokasi, dll)
            $table->text('tindakan_lanjut')->nullable()->after('konteks'); // Tindakan lanjutan yang diperlukan
            $table->text('catatan_keamanan')->nullable()->after('tindakan_lanjut'); // Catatan keamanan penting
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('aturans', function (Blueprint $table) {
            $table->dropColumn([
                'jenis_aturan',
                'gejala_kombinasi',
                'kondisi_parameter',
                'larangan',
                'triage',
                'konteks',
                'tindakan_lanjut',
                'catatan_keamanan'
            ]);
        });
    }
};
