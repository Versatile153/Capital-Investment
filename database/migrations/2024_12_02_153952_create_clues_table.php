<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_xx_xx_xxxxxx_create_clues_table.php
public function up()
{
    Schema::create('clues', function (Blueprint $table) {
        $table->id();
        $table->foreignId('treasure_hunt_id')->constrained()->onDelete('cascade'); // Links to the treasure hunt
        $table->string('title'); // Title for the clue
        $table->text('clue_text'); // The clue itself
        $table->text('correct_answer'); // The correct answer to the clue
        $table->boolean('is_solved')->default(false); // Whether the clue has been solved
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('clues');
}

};
