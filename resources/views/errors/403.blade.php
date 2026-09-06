@extends('layouts.admin')

@section('title', '403 Access Denied')

@push('styles')
<style>
    body { background: #fff !important; }
    .error-page { min-height: calc(100vh - 120px); }
</style>
@endpush

@section('content')
<div class="error-page d-flex flex-column align-items-center justify-content-center text-center px-3 pt-5">
    <img src="{{ asset('error-img/403.png') }}" alt="403 Access Denied" style="max-width: 100%; height: auto; max-height: 400px;">
    <h4 class="mt-4 fw-bold text-dark">Access Denied</h4>
    <p class="text-muted mb-4" style="max-width: 400px;">You don't have permission to access this page.</p>
    <a href="{{ url('/dashboard') }}" class="btn btn-primary px-4 py-2 rounded-pill">Back to Dashboard</a>
</div>
@endsection
