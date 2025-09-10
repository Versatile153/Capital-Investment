<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_xx_xx_xxxxxx_create_user_treasure_hunt_progress_table.php
public function up()
{
    Schema::create('user_treasure_hunt_progress', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // User who is playing
        $table->foreignId('treasure_hunt_id')->constrained()->onDelete('cascade'); // The treasure hunt they're playing
        $table->integer('current_clue_id'); // The clue the user is currently on
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('user_treasure_hunt_progress');
}

};
