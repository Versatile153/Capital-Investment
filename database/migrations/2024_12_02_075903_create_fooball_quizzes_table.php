<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('fooball_quizzes', function (Blueprint $table) {
            $table->id();
        $table->string('question'); // The trivia question
        $table->string('answer'); // The correct answer
        $table->json('options'); // A JSON column for multiple options
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fooball_quizzes');
    }
};
