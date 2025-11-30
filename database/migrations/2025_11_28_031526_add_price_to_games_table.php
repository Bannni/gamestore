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
        Schema::table('games', function (Blueprint $table) {
            // Cek dulu apakah column sudah ada, jika belum baru tambah
            if (!Schema::hasColumn('games', 'price')) {
                $table->decimal('price', 10, 2)->default(0);
            }
            
            if (!Schema::hasColumn('games', 'stock')) {
                $table->integer('stock')->default(0);
            }
            
            if (!Schema::hasColumn('games', 'genre')) {
                $table->string('genre')->nullable();
            }
            
            if (!Schema::hasColumn('games', 'description')) {
                $table->text('description')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tidak perlu drop column di down method untuk safety
    }
};