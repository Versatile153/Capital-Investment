<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_xx_xx_create_matches_table.php
public function up()
{
    Schema::create('matches', function (Blueprint $table) {
        $table->id();
        $table->foreignId('sport_id')->constrained(); // reference to sports table
        $table->string('team_1');
        $table->string('team_2');
        $table->timestamp('match_time');
        $table->string('status')->default('upcoming'); // upcoming, completed
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('matches');
}

};
