<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('game_id')->constrained()->onDelete('cascade');
            $table->integer('rating')->default(1); // 1-5 stars
            $table->text('comment')->nullable();
            $table->timestamps();
            
            $table->unique(['user_id', 'game_id']); // Satu user hanya bisa review sekali per game
        });
    }

    public function down()
    {
        Schema::dropIfExists('reviews');
    }
};