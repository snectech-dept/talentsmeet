@extends('layouts.dashboard-layout')

@section('title', 'Profile Settings')
@section('page-title', 'Profile Settings')

@section('content')
<div class="container py-4">
    <div class="row g-4">
        <!-- Profile Information -->
        <div class="col-12">
            <div class="card shadow-sm border-0 p-4">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <!-- Update Password -->
        <div class="col-12">
            <div class="card shadow-sm border-0 p-4">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <!-- Delete Account -->
        <div class="col-12">
            <div class="card shadow-sm border-0 p-4">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</div>
@endsection
