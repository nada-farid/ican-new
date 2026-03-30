<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSettingsTable extends Migration
{
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('site_name');
            $table->string('phone')->nullable();
            $table->string('email');
            $table->string('address');
            $table->longText('home_short_description')->nullable();
            $table->longText('home_footer')->nullable();
            $table->longText('about_description')->nullable();
            $table->longText('vision')->nullable();
            $table->longText('mission')->nullable();
            $table->longText('message')->nullable();
            $table->longText('number_text')->nullable();
            $table->string('counter_1_text')->nullable();
            $table->string('counter_2_text')->nullable();
            $table->string('counter_3_text')->nullable();
            $table->string('counter_4_text')->nullable();
            $table->integer('counter_1_value')->nullable();
            $table->integer('counter_2_value')->nullable();
            $table->integer('counter_3_value')->nullable();
            $table->integer('counter_4_value')->nullable();
            $table->string('counter_1_icon')->nullable();
            $table->string('counter_2_icon')->nullable();
            $table->string('counter_3_icon')->nullable();
            $table->string('counter_4_icon')->nullable();
            $table->longText('community')->nullable();
            $table->string('community_counter_1_text')->nullable();
            $table->string('community_counter_2_text')->nullable();
            $table->string('community_counter_3_text')->nullable();
            $table->string('community_counter_4_text')->nullable();
            $table->integer('community_counter_1_value')->nullable();
            $table->integer('community_counter_2_value')->nullable();
            $table->integer('community_counter_3_value')->nullable();
            $table->integer('community_counter_4_value')->nullable();
            $table->longText('honor_text')->nullable();
            $table->longText('contact_us_text');
            $table->timestamps();
        });
    }
}