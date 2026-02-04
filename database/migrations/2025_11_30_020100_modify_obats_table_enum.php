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
    public function up()
    {
        // First, we need to modify the columns to use enums
        // Since Laravel's schema builder doesn't support modifying enums directly,
        // we'll use raw SQL for this operation
        
        // For MySQL
        if (config('database.default') === 'mysql') {
            \DB::statement("ALTER TABLE obats 
                MODIFY satuan ENUM('" . implode("','", array_keys(Obat::getUnits())) . "') NOT NULL,
                MODIFY kategori ENUM('" . implode("','", array_keys(Obat::getCategories())) . "')
            ");
        }
        
        // For SQLite (for testing)
        if (config('database.default') === 'sqlite') {
            // SQLite doesn't support ALTER COLUMN with ENUM, so we'll need to create a new table
            // and copy the data over
            Schema::create('obats_temp', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->string('kode_obat')->unique();
                $table->enum('satuan', array_keys(Obat::getUnits()));
                $table->enum('kategori', array_keys(Obat::getCategories()))->nullable();
                $table->text('deskripsi')->nullable();
                $table->decimal('harga_beli', 10, 2)->default(0);
                $table->decimal('harga_jual', 10, 2)->default(0);
                $table->timestamps();
            });
            
            // Copy data from old table to new table
            \DB::insert('INSERT INTO obats_temp SELECT * FROM obats');
            
            // Drop old table and rename new one
            Schema::drop('obats');
            Schema::rename('obats_temp', 'obats');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        // Revert the changes if needed
        if (config('database.default') === 'mysql') {
            \DB::statement("ALTER TABLE obats 
                MODIFY satuan VARCHAR(255) NOT NULL,
                MODIFY kategori VARCHAR(255) NULL");
        }
        
        // For SQLite, we can't easily revert this change
    }
};
