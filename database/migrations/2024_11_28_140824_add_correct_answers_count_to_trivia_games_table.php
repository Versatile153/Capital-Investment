<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCorrectAnswersCountToTriviaGamesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('trivia_games', function (Blueprint $table) {
            // Add the new column to store the number of correct answers
            $table->integer('correct_answers_count')->default(0); // Set default to 0
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('trivia_games', function (Blueprint $table) {
            // Drop the column if we roll back the migration
            $table->dropColumn('correct_answers_count');
        });
    }
}
