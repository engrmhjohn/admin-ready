@extends('layouts.admin')

@section('title', '419 Page Expired')

@push('styles')
<style>
    body { background: #fff !important; }
    .error-page { min-height: calc(100vh - 120px); }
</style>
@endpush

@section('content')
<div class="error-page d-flex flex-column align-items-center justify-content-center text-center px-3 pt-5">
    <img src="{{ asset('error-img/419.png') }}" alt="419 Page Expired" style="max-width: 100%; height: auto; max-height: 400px;">
    <h4 class="mt-4 fw-bold text-dark">Session Expired</h4>
    <p class="text-muted mb-4" style="max-width: 400px;">Your session has expired. Please refresh the page and try again.</p>
    <a href="{{ url('/dashboard') }}" class="btn btn-primary px-4 py-2 rounded-pill">Back to Dashboard</a>
</div>
@endsection
