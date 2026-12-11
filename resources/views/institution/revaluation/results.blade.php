@extends('layouts.dashboard-layout')
@section('title', 'Revaluation Results')
@section('page-title', 'Published Revaluation Results')
@section('content')
<div class="container py-4">
@if($notices->count())<div class="card shadow-sm p-3 mb-4"><h5>Institution notices</h5>@foreach($notices as $notice)<div class="alert alert-info mb-2"><strong>{{ $notice->title }}</strong><br>{{ $notice->body }}<small class="d-block">{{ optional($notice->published_at)->format('d M Y H:i') }}</small></div>@endforeach</div>@endif
<div class="card shadow-sm p-3 table-responsive"><table class="table table-bordered align-middle"><thead><tr><th>UID / Student</th><th>Exam / Programme / Sem</th><th>Subject</th><th>Old mark</th><th>New mark</th><th>Increase %</th><th>Refund</th></tr></thead><tbody>@forelse($applications as $application)<tr><td>{{ $application->student_id }}<br>{{ $application->student->name }}</td><td>{{ $application->exam->name }}<br>{{ $application->programme->name }}<br>Sem {{ $application->semester }}</td><td>{{ $application->examSubject->subject->code }} - {{ $application->examSubject->subject->name }}</td><td>{{ $application->old_te_marks }}</td><td>{{ $application->new_te_marks > $application->old_te_marks ? $application->new_te_marks : $application->old_te_marks }}</td><td>{{ number_format($application->increased_percentage ?? 0, 2) }}%</td><td>@if($application->refund_eligible)<span class="badge bg-success">₹150 {{ ucfirst($application->refund_status) }}</span>@else<span class="text-muted">Not eligible</span>@endif</td></tr>@empty<tr><td colspan="7" class="text-center">No published revaluation results.</td></tr>@endforelse</tbody></table></div>
</div>
@endsection
