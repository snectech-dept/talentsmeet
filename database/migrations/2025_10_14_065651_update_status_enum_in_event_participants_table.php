<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // For MySQL: Alter ENUM column to include "absent"
        DB::statement("ALTER TABLE event_participants MODIFY COLUMN status ENUM('registered', 'attended', 'absent', 'disqualified') DEFAULT 'registered'");
    }

    public function down(): void
    {
        // Rollback to previous version (without absent)
        DB::statement("ALTER TABLE event_participants MODIFY COLUMN status ENUM('registered', 'attended', 'disqualified') DEFAULT 'registered'");
    }
};
