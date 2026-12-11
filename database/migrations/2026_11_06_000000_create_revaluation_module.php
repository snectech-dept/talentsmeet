<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_programmes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->timestamps();
        });

        Schema::create('academic_exams', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->foreignId('programme_id')->constrained('academic_programmes')->cascadeOnDelete();
            $table->unsignedSmallInteger('semester');
            $table->string('status')->default('draft');
            $table->timestamp('revaluation_published_at')->nullable();
            $table->timestamps();
            $table->index(['programme_id', 'semester', 'status']);
        });

        Schema::create('academic_subjects', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->string('name');
            $table->string('paper_type')->default('TE');
            $table->unsignedSmallInteger('theory_max_marks')->default(40);
            $table->unsignedSmallInteger('internal_max_marks')->default(10);
            $table->timestamps();
            $table->unique(['code']);
        });

        Schema::create('academic_exam_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('academic_exams')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('academic_subjects')->cascadeOnDelete();
            $table->foreignId('programme_id')->constrained('academic_programmes')->cascadeOnDelete();
            $table->unsignedSmallInteger('semester');
            $table->string('paper_type')->default('TE');
            $table->unsignedSmallInteger('theory_max_marks')->default(40);
            $table->unsignedSmallInteger('internal_max_marks')->default(10);
            $table->boolean('revaluation_open')->default(true);
            $table->timestamps();
            $table->unique(['exam_id', 'subject_id']);
            $table->index(['exam_id', 'programme_id', 'semester', 'paper_type']);
        });

        Schema::create('academic_marks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('academic_exams')->cascadeOnDelete();
            $table->foreignId('exam_subject_id')->constrained('academic_exam_subjects')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('institution_id')->nullable()->constrained('institutions')->nullOnDelete();
            $table->unsignedSmallInteger('ce_marks')->default(0);
            $table->unsignedSmallInteger('te_marks')->default(0);
            $table->unsignedSmallInteger('total_marks')->default(0);
            $table->string('grade')->nullable();
            $table->decimal('grade_point', 5, 2)->nullable();
            $table->timestamps();
            $table->unique(['exam_id', 'exam_subject_id', 'student_id']);
            $table->index(['exam_id', 'student_id']);
        });

        Schema::create('revaluation_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('academic_exams')->cascadeOnDelete();
            $table->foreignId('exam_subject_id')->constrained('academic_exam_subjects')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('institution_id')->nullable()->constrained('institutions')->nullOnDelete();
            $table->foreignId('programme_id')->constrained('academic_programmes')->cascadeOnDelete();
            $table->unsignedSmallInteger('semester');
            $table->unsignedSmallInteger('old_te_marks');
            $table->unsignedSmallInteger('old_total_marks');
            $table->unsignedSmallInteger('new_te_marks')->nullable();
            $table->unsignedSmallInteger('new_total_marks')->nullable();
            $table->decimal('increased_percentage', 8, 2)->nullable();
            $table->unsignedInteger('fee_amount')->default(150);
            $table->string('payment_status')->default('pending');
            $table->string('status')->default('registered');
            $table->boolean('refund_eligible')->default(false);
            $table->string('refund_status')->default('not_applicable');
            $table->timestamp('evaluated_at')->nullable();
            $table->timestamp('result_published_at')->nullable();
            $table->timestamps();
            $table->unique(['exam_id', 'exam_subject_id', 'student_id']);
            $table->index(['exam_id', 'institution_id', 'programme_id', 'semester', 'payment_status']);
        });

        Schema::create('revaluation_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('revaluation_applications')->cascadeOnDelete();
            $table->unsignedInteger('amount');
            $table->string('status')->default('paid');
            $table->string('reference')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'paid_at']);
        });

        Schema::create('revaluation_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('revaluation_applications')->cascadeOnDelete();
            $table->foreignId('entered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedSmallInteger('te_marks');
            $table->timestamps();
            $table->index(['application_id', 'created_at']);
        });

        Schema::create('revaluation_refunds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('revaluation_applications')->cascadeOnDelete();
            $table->foreignId('institution_id')->nullable()->constrained('institutions')->nullOnDelete();
            $table->unsignedInteger('amount')->default(150);
            $table->string('status')->default('pending');
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
            $table->unique('application_id');
            $table->index(['institution_id', 'status']);
        });

        Schema::create('revaluation_notices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')->nullable()->constrained('institutions')->nullOnDelete();
            $table->foreignId('application_id')->nullable()->constrained('revaluation_applications')->nullOnDelete();
            $table->string('title');
            $table->text('body');
            $table->timestamp('published_at')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->index(['institution_id', 'published_at']);
        });

        Schema::create('academic_result_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('academic_exams')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('institution_id')->nullable()->constrained('institutions')->nullOnDelete();
            $table->unsignedInteger('grand_total')->default(0);
            $table->unsignedInteger('grand_max')->default(0);
            $table->decimal('percentage', 8, 2)->default(0);
            $table->string('grade')->nullable();
            $table->decimal('grade_point', 5, 2)->nullable();
            $table->timestamps();
            $table->unique(['exam_id', 'student_id']);
            $table->index(['exam_id', 'institution_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_result_summaries');
        Schema::dropIfExists('revaluation_notices');
        Schema::dropIfExists('revaluation_refunds');
        Schema::dropIfExists('revaluation_entries');
        Schema::dropIfExists('revaluation_payments');
        Schema::dropIfExists('revaluation_applications');
        Schema::dropIfExists('academic_marks');
        Schema::dropIfExists('academic_exam_subjects');
        Schema::dropIfExists('academic_subjects');
        Schema::dropIfExists('academic_exams');
        Schema::dropIfExists('academic_programmes');
    }
};
