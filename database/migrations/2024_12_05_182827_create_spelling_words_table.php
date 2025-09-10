<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // database/migrations/YYYY_MM_DD_create_spelling_words_table.php

public function up()
{
    Schema::create('spelling_words', function (Blueprint $table) {
        $table->id();
        $table->string('word');
        $table->text('hint');  // Description or hint for the word
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('spelling_words');
}

};
