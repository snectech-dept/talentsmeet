<?php

// database/migrations/2025_10_17_000002_create_category_leaderboard_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCategoryLeaderboardTable extends Migration
{
    public function up()
    {
        Schema::create('category_leaderboard', function (Blueprint $table) {
            $table->id();
            $table->string('category_name');
            $table->integer('total_points')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('category_leaderboard');
    }
}
