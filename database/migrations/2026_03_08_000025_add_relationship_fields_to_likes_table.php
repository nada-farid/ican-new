<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToLikesTable extends Migration
{
    public function up()
    {
        Schema::table('likes', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id', 'user_fk_10804457')->references('id')->on('users');
            $table->unsignedBigInteger('story_id')->nullable();
            $table->foreign('story_id', 'story_fk_10804458')->references('id')->on('stories');
        });
    }
}
