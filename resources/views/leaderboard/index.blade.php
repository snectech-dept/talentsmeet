@extends('layouts.dashboard-layout')

@section('title', 'Leaderboard')
@section('page-title', 'Leaderboard')
@section('content')

<div class="container py-4">

    <x-results.summary 
        :institutionPoints="$institutionPoints" 
        :categoryInstitutionPoints="$categoryInstitutionPoints"
        :institutions="$institutions" 
        :allStudentCategories="$allStudentCategories"
    />


</div>
@endsection
