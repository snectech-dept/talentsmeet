<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // SQLite already supports the full status values through the original table definition.
        if (DB::connection()->getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE event_participants MODIFY COLUMN status ENUM('registered', 'attended', 'absent', 'disqualified') DEFAULT 'registered'");
        }
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE event_participants MODIFY COLUMN status ENUM('registered', 'attended', 'disqualified') DEFAULT 'registered'");
        }
    }
};
