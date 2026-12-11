<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('institutions', function (Blueprint $table) {
            $table->foreignId('stream_id')->nullable()->constrained()->onDelete('set null');
            $table->string('district')->nullable();
            $table->string('affiliation_number')->nullable();
            $table->text('postal_address')->nullable();
            $table->string('principal_name')->nullable();
            $table->string('principal_contact')->nullable();
            $table->string('vice_principal_name')->nullable();
            $table->string('vice_principal_contact')->nullable();
            $table->string('office_incharge_name')->nullable();
            $table->string('office_incharge_contact')->nullable();
        });
    }

    public function down()
    {
        Schema::table('institutions', function (Blueprint $table) {
            $table->dropForeign(['stream_id']);
            $table->dropColumn([
                'stream_id','district','affiliation_number','postal_address',
                'principal_name','principal_contact',
                'vice_principal_name','vice_principal_contact',
                'office_incharge_name','office_incharge_contact'
            ]);
        });
    }
};
