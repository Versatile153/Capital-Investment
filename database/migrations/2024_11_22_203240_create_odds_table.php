<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // database/migrations/xxxx_xx_xx_create_odds_table.php
public function up()
{
    Schema::create('odds', function (Blueprint $table) {
        $table->id();
        $table->foreignId('match_id')->constrained(); // reference to matches table
        $table->float('home_win_odds');
        $table->float('away_win_odds');
        $table->float('draw_odds');
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('odds');
}

};
