<?php



use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGameQuestionsTable extends Migration
{
    public function up()
    {
        Schema::create('game_questions', function (Blueprint $table) {
            $table->id();
            $table->string('question'); // Column for the question text
            $table->text('options'); // Store options as JSON
            $table->string('correct_answer'); // Correct answer
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('game_questions');
    }
}
