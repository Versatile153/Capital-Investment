<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCorrectAnswersCountToMathChallengeAnswersTable extends Migration
{
    public function up()
    {
        Schema::table('math_challenge_answers', function (Blueprint $table) {
            $table->integer('correct_answers_count')->default(0); // Add the column with a default value
        });
    }

    public function down()
    {
        Schema::table('math_challenge_answers', function (Blueprint $table) {
            $table->dropColumn('correct_answers_count'); // Remove the column if rolling back
        });
    }
}
