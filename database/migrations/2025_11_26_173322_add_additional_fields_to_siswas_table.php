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
        Schema::table('siswas', function (Blueprint $table) {
            $table->text('alamat')->nullable()->after('tanggal_lahir');
            $table->string('berat_badan')->nullable()->after('alamat');
            $table->string('tinggi_badan')->nullable()->after('berat_badan');
            $table->enum('status', ['aktif', 'pindah'])->default('aktif')->after('tinggi_badan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('siswas', function (Blueprint $table) {
            $table->dropColumn(['alamat', 'berat_badan', 'tinggi_badan', 'status']);
        });
    }
};
