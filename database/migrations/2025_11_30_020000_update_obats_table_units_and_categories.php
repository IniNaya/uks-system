<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Obat;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, update the satuan column to use enum
        Schema::table('obats', function (Blueprint $table) {
            $table->enum('satuan', [
                Obat::UNIT_STRIP,
                Obat::UNIT_BOTOL,
                Obat::UNIT_TUBE,
                Obat::UNIT_PCS,
                Obat::UNIT_BOX,
                Obat::UNIT_ROLL,
            ])->change();

            $table->enum('kategori', [
                Obat::CATEGORY_TABLET,
                Obat::CATEGORY_CAIRAN,
                Obat::CATEGORY_SALEP,
                Obat::CATEGORY_ALAT,
            ])->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert the changes if needed
        Schema::table('obats', function (Blueprint $table) {
            $table->string('satuan')->change();
            $table->string('kategori')->nullable()->change();
        });
    }
};
