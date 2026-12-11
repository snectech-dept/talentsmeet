<?php

namespace App\Http\Controllers\Institution;

use App\Http\Controllers\Controller;
use App\Models\AcademicExam;
use App\Models\AcademicExamSubject;
use App\Models\AcademicProgramme;
use App\Models\RevaluationApplication;
use App\Models\RevaluationNotice;
use App\Models\RevaluationRefund;
use App\Models\Student;
use App\Services\RevaluationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RevaluationController extends Controller
{
    public function __construct(private readonly RevaluationService $service) {}

    public function index(Request $request)
    {
        $institution = Auth::user()->institutionAccount;
        abort_unless($institution, 403, 'Institution account is required.');

        $applications = RevaluationApplication::with(['exam', 'examSubject.subject', 'student', 'programme'])
            ->where('institution_id', $institution->id)
            ->when($request->filled('exam_id'), fn ($q) => $q->where('exam_id', $request->integer('exam_id')))
            ->when($request->filled('programme_id'), fn ($q) => $q->where('programme_id', $request->integer('programme_id')))
            ->when($request->filled('semester'), fn ($q) => $q->where('semester', $request->integer('semester')))
            ->when($request->filled('subject_code'), fn ($q) => $q->whereHas('examSubject.subject', fn ($s) => $s->where('code', 'like', '%'.$request->string('subject_code').'%')))
            ->when($request->filled('payment_status'), fn ($q) => $q->where('payment_status', $request->string('payment_status')))
            ->latest()->get();

        return view('institution.revaluation.index', [
            'institution' => $institution,
            'applications' => $applications,
            'exams' => AcademicExam::with('programme')->orderByDesc('id')->get(),
            'programmes' => AcademicProgramme::orderBy('name')->get(),
            'students' => Student::where('institution_id', $institution->id)->orderBy('name')->get(),
            'subjects' => AcademicExamSubject::with(['exam', 'subject'])->where('revaluation_open', true)->where('paper_type', 'TE')->orderBy('semester')->get(),
        ]);
    }

    public function register(Request $request)
    {
        $data = $request->validate(['exam_subject_id' => ['required', 'exists:academic_exam_subjects,id'], 'student_id' => ['required', 'exists:students,id']]);
        $institution = Auth::user()->institutionAccount;
        $student = Student::where('institution_id', $institution->id)->findOrFail($data['student_id']);
        $subject = AcademicExamSubject::findOrFail($data['exam_subject_id']);
        $this->service->register($student, $subject);

        return back()->with('success', 'Revaluation registered at ₹150. Payment is pending.');
    }

    public function pay(RevaluationApplication $application)
    {
        $this->authorizeInstitution($application);
        $this->service->recordPayment($application, 'PORTAL-'.now()->format('YmdHis').'-'.$application->id);
        return back()->with('success', 'Payment recorded. The paper is now available for college evaluation.');
    }

    public function marks(Request $request)
    {
        $institution = Auth::user()->institutionAccount;
        $applications = RevaluationApplication::with(['exam', 'examSubject.subject', 'student'])
            ->where('institution_id', $institution->id)->where('payment_status', 'paid')
            ->when($request->filled('exam_id'), fn ($q) => $q->where('exam_id', $request->integer('exam_id')))
            ->when($request->filled('exam_subject_id'), fn ($q) => $q->where('exam_subject_id', $request->integer('exam_subject_id')))
            ->orderBy('status')->orderBy('id')->get();

        return view('institution.revaluation.marks', ['applications' => $applications, 'exams' => AcademicExam::orderByDesc('id')->get(), 'subjects' => AcademicExamSubject::with('subject')->where('paper_type', 'TE')->get()]);
    }

    public function storeMark(Request $request, RevaluationApplication $application)
    {
        $this->authorizeInstitution($application);
        $data = $request->validate(['te_marks' => ['required', 'integer', 'min:0']]);
        $this->service->saveCollegeMark($application, (int) $data['te_marks'], Auth::id());
        return back()->with('success', 'Theory mark saved.');
    }

    public function print(Request $request)
    {
        $institution = Auth::user()->institutionAccount;
        $applications = RevaluationApplication::with(['exam', 'examSubject.subject', 'student', 'programme'])
            ->where('institution_id', $institution->id)
            ->when($request->filled('exam_id'), fn ($q) => $q->where('exam_id', $request->integer('exam_id')))
            ->latest()->get();
        return view('institution.revaluation.print', compact('institution', 'applications'));
    }

    public function results()
    {
        $institution = Auth::user()->institutionAccount;
        $applications = RevaluationApplication::with(['exam', 'examSubject.subject', 'student', 'programme', 'refund'])
            ->where('institution_id', $institution->id)->where('status', 'published')->latest()->get();
        $notices = RevaluationNotice::where('institution_id', $institution->id)->latest('published_at')->get();
        return view('institution.revaluation.results', compact('institution', 'applications', 'notices'));
    }

    private function authorizeInstitution(RevaluationApplication $application): void
    {
        $institutionId = Auth::user()->institutionAccount?->id;
        abort_unless($institutionId && $application->institution_id === $institutionId, 403, 'Unauthorized access.');
    }
}
