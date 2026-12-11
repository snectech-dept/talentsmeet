<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::connection()->getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE events MODIFY status ENUM('upcoming','completed','result_published','ongoing','cancelled') NOT NULL DEFAULT 'upcoming'");
        }
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE events MODIFY status ENUM('upcoming','completed','result_published') NOT NULL DEFAULT 'upcoming'");
        }
    }
};
