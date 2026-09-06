@extends('layouts.admin')

@section('title', '404 Not Found')

@push('styles')
<style>
    body { background: #fff !important; }
    .error-page { min-height: calc(100vh - 120px); }
</style>
@endpush

@section('content')
<div class="error-page d-flex flex-column align-items-center justify-content-center text-center px-3 pt-5">
    <img src="{{ asset('error-img/404.png') }}" alt="404 Not Found" style="max-width: 100%; height: auto; max-height: 400px;">
    <h4 class="mt-4 fw-bold text-dark">Page Not Found</h4>
    <p class="text-muted mb-4" style="max-width: 400px;">The page you are looking for doesn't exist or has been moved.</p>
    <a href="{{ url('/dashboard') }}" class="btn btn-primary px-4 py-2 rounded-pill">Back to Dashboard</a>
</div>
@endsection
