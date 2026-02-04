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
        Schema::create('aturan_obat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aturan_id')->constrained('aturans')->onDelete('cascade');
            $table->foreignId('obat_id')->constrained('obats')->onDelete('cascade');
            $table->text('keterangan')->nullable(); // Keterangan penggunaan obat untuk penyakit ini
            $table->timestamps();
            
            // Ensure unique combination
            $table->unique(['aturan_id', 'obat_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aturan_obat');
    }
};
