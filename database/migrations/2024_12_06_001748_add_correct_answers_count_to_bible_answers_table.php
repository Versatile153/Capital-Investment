<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('bible_answers', function (Blueprint $table) {
        $table->integer('correct_answers_count')->default(0);
    });
}

public function down()
{
    Schema::table('bible_answers', function (Blueprint $table) {
        $table->dropColumn('correct_answers_count');
    });
}

};
