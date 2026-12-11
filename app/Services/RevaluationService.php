<?php

namespace App\Services;

use App\Models\AcademicExam;
use App\Models\AcademicExamSubject;
use App\Models\AcademicMark;
use App\Models\AcademicResultSummary;
use App\Models\RevaluationApplication;
use App\Models\RevaluationEntry;
use App\Models\RevaluationNotice;
use App\Models\RevaluationPayment;
use App\Models\RevaluationRefund;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RevaluationService
{
    public const FEE = 150;
    public const REFUND_PERCENTAGE = 15;

    public function register(Student $student, AcademicExamSubject $examSubject): RevaluationApplication
    {
        if ($examSubject->paper_type !== 'TE' || !$examSubject->revaluation_open) {
            throw ValidationException::withMessages(['subject' => 'Revaluation is available only for open theory papers (TE).']);
        }

        $mark = AcademicMark::query()
            ->where('exam_id', $examSubject->exam_id)
            ->where('exam_subject_id', $examSubject->id)
            ->where('student_id', $student->id)
            ->first();

        if (!$mark) {
            throw ValidationException::withMessages(['student' => 'Original marks are not available for this student and paper.']);
        }

        return RevaluationApplication::firstOrCreate(
            ['exam_id' => $examSubject->exam_id, 'exam_subject_id' => $examSubject->id, 'student_id' => $student->id],
            [
                'institution_id' => $student->institution_id,
                'programme_id' => $examSubject->programme_id,
                'semester' => $examSubject->semester,
                'old_te_marks' => $mark->te_marks,
                'old_total_marks' => $mark->total_marks,
                'fee_amount' => self::FEE,
                'payment_status' => 'pending',
                'status' => 'registered',
            ]
        );
    }

    public function recordPayment(RevaluationApplication $application, ?string $reference = null): RevaluationPayment
    {
        return DB::transaction(function () use ($application, $reference) {
            $payment = RevaluationPayment::create([
                'application_id' => $application->id,
                'amount' => self::FEE,
                'status' => 'paid',
                'reference' => $reference,
                'paid_at' => now(),
            ]);

            $application->update(['fee_amount' => self::FEE, 'payment_status' => 'paid', 'status' => 'paid']);
            return $payment;
        });
    }

    public function saveCollegeMark(RevaluationApplication $application, int $newTeMarks, ?int $userId = null): RevaluationEntry
    {
        $application->loadMissing('examSubject');
        if ($application->payment_status !== 'paid') {
            throw ValidationException::withMessages(['application' => 'Only paid papers can be evaluated.']);
        }

        $max = (int) $application->examSubject->theory_max_marks;
        if ($newTeMarks < 0 || $newTeMarks > $max) {
            throw ValidationException::withMessages(['te_marks' => "Theory marks must be between 0 and {$max}."]);
        }

        return DB::transaction(function () use ($application, $newTeMarks, $userId, $max) {
            $entry = RevaluationEntry::create([
                'application_id' => $application->id,
                'entered_by' => $userId,
                'te_marks' => $newTeMarks,
            ]);

            $increase = max(0, $newTeMarks - $application->old_te_marks);
            $percentage = $max > 0 ? round(($increase / $max) * 100, 2) : 0;
            $application->update([
                'new_te_marks' => $newTeMarks,
                'new_total_marks' => $application->old_total_marks + ($newTeMarks - $application->old_te_marks),
                'increased_percentage' => $percentage,
                'status' => 'evaluated',
                'evaluated_at' => now(),
            ]);

            return $entry;
        });
    }

    public function publish(AcademicExam $exam): int
    {
        return DB::transaction(function () use ($exam) {
            $applications = RevaluationApplication::query()
                ->with(['examSubject', 'student', 'institution'])
                ->where('exam_id', $exam->id)
                ->where('payment_status', 'paid')
                ->where('status', 'evaluated')
                ->get();

            foreach ($applications as $application) {
                $this->applyPublishedMark($application);
            }

            $exam->update(['status' => 'revaluation_published', 'revaluation_published_at' => now()]);
            return $applications->count();
        });
    }

    protected function applyPublishedMark(RevaluationApplication $application): void
    {
        $higher = $application->new_te_marks !== null && $application->new_te_marks > $application->old_te_marks;
        $mark = AcademicMark::query()
            ->where('exam_id', $application->exam_id)
            ->where('exam_subject_id', $application->exam_subject_id)
            ->where('student_id', $application->student_id)
            ->firstOrFail();

        if ($higher) {
            $total = $mark->ce_marks + $application->new_te_marks;
            [$grade, $gradePoint] = $this->grade($total, (int) $mark->ce_marks + (int) $application->examSubject->theory_max_marks);
            $mark->update(['te_marks' => $application->new_te_marks, 'total_marks' => $total, 'grade' => $grade, 'grade_point' => $gradePoint]);

            $eligible = (float) $application->increased_percentage >= self::REFUND_PERCENTAGE;
            $application->update(['refund_eligible' => $eligible, 'refund_status' => $eligible ? 'pending' : 'not_applicable', 'status' => 'published', 'result_published_at' => now()]);

            if ($eligible) {
                RevaluationRefund::firstOrCreate(['application_id' => $application->id], ['institution_id' => $application->institution_id, 'amount' => self::FEE, 'status' => 'pending']);
                if ($application->institution_id) {
                    RevaluationNotice::create(['institution_id' => $application->institution_id, 'application_id' => $application->id, 'title' => 'Revaluation refund eligible', 'body' => "Refund of ₹" . self::FEE . " is eligible for {$application->student->name} in {$application->examSubject->subject->name}.", 'published_at' => now()]);
                }
            }
        } else {
            $application->update(['refund_eligible' => false, 'refund_status' => 'not_applicable', 'status' => 'published', 'result_published_at' => now()]);
        }

        $this->rebuildSummary($application->exam_id, $application->student_id);
    }

    public function processRefund(RevaluationRefund $refund): void
    {
        DB::transaction(function () use ($refund) {
            $refund->update(['status' => 'processed', 'processed_at' => now()]);
            $refund->application()->update(['refund_status' => 'processed']);
        });
    }

    public function rebuildSummary(int $examId, int $studentId): AcademicResultSummary
    {
        $marks = AcademicMark::query()
            ->with('examSubject')
            ->where('exam_id', $examId)
            ->where('student_id', $studentId)
            ->get();
        $total = (int) $marks->sum('total_marks');
        $max = (int) $marks->sum(fn ($mark) => (int) $mark->ce_marks + (int) ($mark->examSubject?->theory_max_marks ?? 0));
        [$grade, $gradePoint] = $this->grade($total, $max);
        $student = Student::findOrFail($studentId);

        return AcademicResultSummary::updateOrCreate(
            ['exam_id' => $examId, 'student_id' => $studentId],
            ['institution_id' => $student->institution_id, 'grand_total' => $total, 'grand_max' => $max, 'percentage' => $max > 0 ? round(($total / $max) * 100, 2) : 0, 'grade' => $grade, 'grade_point' => $gradePoint]
        );
    }

    public function grade(int $total, int $max): array
    {
        $percentage = $max > 0 ? ($total / $max) * 100 : 0;
        return match (true) {
            $percentage >= 90 => ['A+', 10.0],
            $percentage >= 80 => ['A', 9.0],
            $percentage >= 70 => ['B+', 8.0],
            $percentage >= 60 => ['B', 7.0],
            $percentage >= 50 => ['C', 6.0],
            $percentage >= 40 => ['D', 5.0],
            default => ['F', 0.0],
        };
    }
}
