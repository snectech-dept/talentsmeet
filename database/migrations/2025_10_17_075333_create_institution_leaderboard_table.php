<?php

// database/migrations/2025_10_17_000001_create_institution_leaderboard_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInstitutionLeaderboardTable extends Migration
{
    public function up()
    {
        Schema::create('institution_leaderboard', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')->constrained()->cascadeOnDelete();
            $table->integer('total_points')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('institution_leaderboard');
    }
}
