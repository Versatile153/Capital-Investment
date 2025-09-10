<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommunityChatsTable extends Migration
{
    public function up()
    {
        Schema::create('community_chats', function (Blueprint $table) {
            $table->id();
            $table->string('player_name');
            $table->text('message');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('community_chats');
    }
}

