<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('trivia_games', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('game_type');
        $table->decimal('stake_amount', 8, 2);
        $table->decimal('winning_amount', 8, 2)->nullable();
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('trivia_games');
}

};
