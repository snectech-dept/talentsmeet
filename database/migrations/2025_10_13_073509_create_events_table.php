<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete(); // admin user
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('poster')->nullable(); // storage path
            $table->date('date')->nullable();
            $table->time('time')->nullable();
            $table->integer('max_participants')->nullable(); // null => unlimited
            $table->string('duration')->nullable(); // e.g. '2 hours'
            $table->enum('status',['draft','published'])->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('events');
    }
};
