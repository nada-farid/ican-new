<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToCommentsTable extends Migration
{
    public function up()
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id', 'user_fk_10804451')->references('id')->on('users');
            $table->unsignedBigInteger('story_id')->nullable();
            $table->foreign('story_id', 'story_fk_10804452')->references('id')->on('stories');
        });
    }
}
