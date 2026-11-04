<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('event_stream', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('stream_id')->constrained('streams')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['event_id', 'stream_id']);
        });

        // Drop the single stream_id column if present
        if (Schema::hasColumn('events', 'stream_id')) {
            Schema::table('events', function (Blueprint $table) {
                $table->dropForeign(['stream_id']);
                $table->dropColumn('stream_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_stream');
        Schema::table('events', function (Blueprint $table) {
            $table->foreignId('stream_id')->nullable()->constrained('streams')->nullOnDelete();
        });
    }
};
