@extends('layouts.dashboard-layout')

@section('title', 'Manage FAQs')
@section('page-title', 'Manage FAQs')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-question-circle"></i> All FAQs</h5>
            <a href="{{ route('admin.faqs.create') }}" class="btn btn-gradient">
                <i class="bi bi-plus-circle"></i> Add FAQ
            </a>
        </div>
        <div class="card-body table-responsive">
            @if($faqs->count())
            <table class="table table-bordered text-center align-middle table-hover" id="faqsTable">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Question</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($faqs as $faq)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $faq->question }}</td>
                        <td>{{ $faq->status ? 'Active' : 'Inactive' }}</td>
                        <td>
                            <a href="{{ route('admin.faqs.edit', $faq->id) }}" class="btn btn-gradient btn-sm">
                                <i class="fas fa-pen"></i>
                            </a>
                            <form action="{{ route('admin.faqs.destroy', $faq->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <p class="text-center mb-0">No FAQs added yet.</p>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    new DataTable('#faqsTable', {
        responsive: true,
        pageLength: 10,
        lengthMenu: [
            [10, 25, 50, 100, -1],
            [10, 25, 50, 100, 'All']
        ],
    });
});
</script>
@endsection
