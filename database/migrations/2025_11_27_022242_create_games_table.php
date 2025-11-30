<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Jika table games sudah ada, tambahkan missing columns
        if (Schema::hasTable('games')) {
            Schema::table('games', function (Blueprint $table) {
                if (!Schema::hasColumn('games', 'title')) {
                    $table->string('title');
                }
                if (!Schema::hasColumn('games', 'description')) {
                    $table->text('description')->nullable();
                }
                if (!Schema::hasColumn('games', 'price')) {
                    $table->decimal('price', 10, 2)->default(0);
                }
                if (!Schema::hasColumn('games', 'genre')) {
                    $table->string('genre')->nullable();
                }
                if (!Schema::hasColumn('games', 'stock')) {
                    $table->integer('stock')->default(0);
                }
                if (!Schema::hasColumn('games', 'image')) {
                    $table->string('image')->nullable();
                }
            });
        } else {
            // Jika table belum ada, buat baru
            Schema::create('games', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('description')->nullable();
                $table->decimal('price', 10, 2)->default(0);
                $table->string('genre')->nullable();
                $table->integer('stock')->default(0);
                $table->string('image')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Jangan drop table untuk safety
    }
};