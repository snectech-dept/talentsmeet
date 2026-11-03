<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('points_masters', function (Blueprint $table) {
            $table->id();
            $table->string('point_category'); // Example: "Cultural Events", "Sports", "Quiz", etc.
            $table->integer('first')->default(10);
            $table->integer('second')->default(7);
            $table->integer('third')->default(5);
            $table->integer('participation')->default(2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('points_masters');
    }
};
