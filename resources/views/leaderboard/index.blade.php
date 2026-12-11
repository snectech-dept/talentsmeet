@extends('layouts.dashboard-layout')

@section('title', 'Leaderboard')
@section('page-title', 'Leaderboard')
@section('content')

<div class="container py-4">

    <x-results.summary 
        :institutionPoints="$institutionPoints" 
        :streamInstitutionPoints="$streamInstitutionPoints"
        :categoryInstitutionPoints="$categoryInstitutionPoints"
        :institutions="$institutions" 
        :streams="$streams"
        :allStudentCategories="$allStudentCategories"
    />


</div>
@endsection
