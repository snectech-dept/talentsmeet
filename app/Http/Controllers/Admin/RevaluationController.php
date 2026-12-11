<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicExam;
use App\Models\AcademicProgramme;
use App\Models\AcademicSubject;
use App\Models\Institution;
use App\Models\RevaluationApplication;
use App\Models\RevaluationRefund;
use App\Services\RevaluationService;
use Illuminate\Http\Request;

class RevaluationController extends Controller
{
    public function __construct(private readonly RevaluationService $service) {}

    public function index(Request $request)
    {
        $applications = RevaluationApplication::with(['exam', 'examSubject.subject', 'student', 'institution', 'programme', 'refund'])
            ->when($request->filled('subject_code'), fn ($q) => $q->whereHas('examSubject.subject', fn ($s) => $s->where('code', 'like', '%'.$request->string('subject_code').'%')))
            ->when($request->filled('institution_id'), fn ($q) => $q->where('institution_id', $request->integer('institution_id')))
            ->when($request->filled('exam_id'), fn ($q) => $q->where('exam_id', $request->integer('exam_id')))
            ->when($request->filled('programme_id'), fn ($q) => $q->where('programme_id', $request->integer('programme_id')))
            ->when($request->filled('semester'), fn ($q) => $q->where('semester', $request->integer('semester')))
            ->when($request->filled('payment_status'), fn ($q) => $q->where('payment_status', $request->string('payment_status')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('student_id'), fn ($q) => $q->where('student_id', $request->integer('student_id')))
            ->when($request->filled('student_name'), fn ($q) => $q->whereHas('student', fn ($s) => $s->where('name', 'like', '%'.$request->string('student_name').'%')))
            ->when($request->filled('old_te_marks'), fn ($q) => $q->where('old_te_marks', $request->integer('old_te_marks')))
            ->when($request->filled('new_te_marks'), fn ($q) => $q->where('new_te_marks', $request->integer('new_te_marks')))
            ->when($request->filled('increase_from'), fn ($q) => $q->where('increased_percentage', '>=', $request->float('increase_from')))
            ->latest()->get();

        return view('admin.revaluation.index', [
            'applications' => $applications,
            'institutions' => Institution::orderBy('name')->get(),
            'exams' => AcademicExam::with('programme')->orderByDesc('id')->get(),
            'programmes' => AcademicProgramme::orderBy('name')->get(),
            'subjects' => AcademicSubject::orderBy('code')->get(),
        ]);
    }

    public function publish(AcademicExam $exam)
    {
        $count = $this->service->publish($exam);
        return back()->with('success', "Published {$count} evaluated revaluation application(s).");
    }

    public function refunds(Request $request)
    {
        $refunds = RevaluationRefund::with(['application.exam', 'application.examSubject.subject', 'application.student', 'application.programme', 'institution'])
            ->when($request->filled('institution_id'), fn ($q) => $q->where('institution_id', $request->integer('institution_id')))
            ->when($request->filled('programme_id'), fn ($q) => $q->whereHas('application', fn ($a) => $a->where('programme_id', $request->integer('programme_id'))))
            ->when($request->filled('exam_id'), fn ($q) => $q->whereHas('application', fn ($a) => $a->where('exam_id', $request->integer('exam_id'))))
            ->when($request->filled('subject_code'), fn ($q) => $q->whereHas('application.examSubject.subject', fn ($s) => $s->where('code', 'like', '%'.$request->string('subject_code').'%')))
            ->when($request->filled('semester'), fn ($q) => $q->whereHas('application', fn ($a) => $a->where('semester', $request->integer('semester'))))
            ->when($request->filled('student_id'), fn ($q) => $q->whereHas('application', fn ($a) => $a->where('student_id', $request->integer('student_id'))))
            ->when($request->filled('student_name'), fn ($q) => $q->whereHas('application.student', fn ($s) => $s->where('name', 'like', '%'.$request->string('student_name').'%')))
            ->when($request->filled('old_te_marks'), fn ($q) => $q->whereHas('application', fn ($a) => $a->where('old_te_marks', $request->integer('old_te_marks'))))
            ->when($request->filled('new_te_marks'), fn ($q) => $q->whereHas('application', fn ($a) => $a->where('new_te_marks', $request->integer('new_te_marks'))))
            ->when($request->filled('increase_from'), fn ($q) => $q->whereHas('application', fn ($a) => $a->where('increased_percentage', '>=', $request->float('increase_from'))))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()->get();
        return view('admin.revaluation.refunds', ['refunds' => $refunds, 'institutions' => Institution::orderBy('name')->get(), 'programmes' => AcademicProgramme::orderBy('name')->get()]);
    }

    public function processRefund(RevaluationRefund $refund)
    {
        $this->service->processRefund($refund);
        return back()->with('success', 'Refund marked as processed.');
    }

    public function print(Request $request)
    {
        $applications = RevaluationApplication::with(['exam', 'examSubject.subject', 'student', 'institution', 'programme', 'refund'])
            ->when($request->filled('institution_id'), fn ($q) => $q->where('institution_id', $request->integer('institution_id')))
            ->when($request->filled('exam_id'), fn ($q) => $q->where('exam_id', $request->integer('exam_id')))
            ->when($request->filled('programme_id'), fn ($q) => $q->where('programme_id', $request->integer('programme_id')))
            ->latest()->get();
        return view('admin.revaluation.print', compact('applications'));
    }
}
