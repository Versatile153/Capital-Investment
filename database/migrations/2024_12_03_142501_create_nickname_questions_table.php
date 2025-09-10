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
        Schema::create('nickname_questions', function (Blueprint $table) {
            $table->id();
            $table->string('question'); // Column for the question text
            $table->text('options'); // Store options as JSON
            $table->string('correct_answer'); // Correct answer
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nickname_questions');
    }
};
