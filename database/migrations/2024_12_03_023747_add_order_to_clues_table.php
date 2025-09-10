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
    Schema::table('clues', function (Blueprint $table) {
        $table->integer('order')->after('id'); // Replace 'id' with an appropriate column
    });
}

public function down()
{
    Schema::table('clues', function (Blueprint $table) {
        $table->dropColumn('order');
    });
}

};
