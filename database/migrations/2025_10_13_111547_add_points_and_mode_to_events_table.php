<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->foreignId('points_master_id')->nullable()->constrained('points_masters')->nullOnDelete();
            $table->enum('event_mode', ['stage', 'non-stage'])->default('stage');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropConstrainedForeignId('points_master_id');
            $table->dropColumn('event_mode');
        });
    }
};
