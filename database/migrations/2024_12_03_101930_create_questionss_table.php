<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuestionssTable extends Migration
{
    public function up()
    {
        Schema::create('questionss', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->json('options'); // Store multiple choice options
            $table->string('correct_answer');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('questions');
    }
}
