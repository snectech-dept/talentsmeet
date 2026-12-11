<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('category_leaderboard', function (Blueprint $table) {
            if (!Schema::hasColumn('category_leaderboard', 'institution_id')) {
                $table->unsignedBigInteger('institution_id')->after('category_name')->nullable();
                $table->foreign('institution_id')->references('id')->on('institutions')->onDelete('cascade');
            }

            if (!Schema::hasColumn('category_leaderboard', 'total_points')) {
                $table->integer('total_points')->default(0)->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('category_leaderboard', function (Blueprint $table) {
            if (Schema::hasColumn('category_leaderboard', 'institution_id')) {
                $table->dropForeign(['institution_id']);
                $table->dropColumn('institution_id');
            }
        });
    }
};
