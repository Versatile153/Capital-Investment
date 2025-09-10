<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // database/migrations/YYYY_MM_DD_create_spelling_game_answers_table.php

public function up()
{
    Schema::create('spelling_game_answers', function (Blueprint $table) {
        $table->id();
        $table->foreignId('game_id')->constrained('spelling_games')->onDelete('cascade');
        $table->foreignId('word_id')->constrained('spelling_words')->onDelete('cascade');
        $table->string('user_answer');
        $table->boolean('is_correct')->default(false);  // Whether the user's answer is correct
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('spelling_game_answers');
}

};
