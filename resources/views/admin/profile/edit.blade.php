@extends('layouts.admin')
@section('title', 'Profile Settings')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-with-nav">
                    <div class="card-header">
                        <div class="row row-nav-line">
                            <ul class="nav nav-tabs nav-line nav-color-secondary w-100 ps-4" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active show" data-bs-toggle="tab" href="#profile" role="tab" aria-selected="true">Edit Profile</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#password" role="tab" aria-selected="false">Change Password</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="tab-content">

                            {{-- Edit Profile Tab --}}
                            <div class="tab-pane active show" id="profile" role="tabpanel">
                                <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                                    @csrf
                                    @method('patch')

                                    <div class="row mt-3">

                                        {{-- Name --}}
                                        <div class="col-md-4 mb-3">
                                            <div class="form-group form-group-default">
                                                <label for="name"><span class="text-danger">*</span>Name</label>
                                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Name" value="{{ $user->name }}">
                                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>

                                        {{-- Phone --}}
                                        <div class="col-md-4 mb-3">
                                            <div class="form-group form-group-default">
                                                <label for="phone">Phone</label>
                                                <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ $user->phone }}" placeholder="Phone">
                                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>

                                        {{-- Email --}}
                                        <div class="col-md-4 mb-3">
                                            <div class="form-group form-group-default">
                                                <label for="email"><span class="text-danger">*</span>Email</label>
                                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="Email" value="{{ $user->email }}" {{ $user->email ? 'readonly' : '' }}>
                                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>

                                        {{-- Username --}}
                                        <div class="col-md-4 mb-3">
                                            <div class="form-group form-group-default">
                                                <label for="username">Username</label>
                                                <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" placeholder="Username" value="{{  $user->username }}" {{ $user->username ? 'readonly' : '' }}>
                                                @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>

                                        {{-- Birth Date --}}
                                        <div class="col-md-4 mb-3">
                                            <div class="form-group form-group-default">
                                                <label for="dob">Birth Date</label>
                                                <input type="text" class="form-control datepicker @error('dob') is-invalid @enderror" id="dob" name="dob" value="{{ $user->dob }}" placeholder="Birth Date">
                                                @error('dob')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>

                                        {{-- Gender --}}
                                        <div class="col-md-4 mb-3">
                                            <div class="form-group form-group-default">
                                                <label for="gender">Gender</label>
                                                <select class="form-select select2 @error('gender') is-invalid @enderror" id="gender" name="gender">
                                                    <option value="" {{  $user->gender == '' ? 'selected' : '' }}>Select Gender</option>
                                                    <option value="Male" {{  $user->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                                    <option value="Female" {{  $user->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                                    <option value="Other" {{  $user->gender == 'Other' ? 'selected' : '' }}>Other</option>
                                                </select>
                                                @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                        {{-- Image Upload --}}
                                        <div class="col-md-4 mb-3">
                                            <div class="form-group form-group-default">
                                                <label for="image">Image</label>
                                                <input type="file" class="form-control dropify @error('image') is-invalid @enderror" id="image" name="image" @if($user->image) data-default-file="{{ asset($user->image) }}" @endif>
                                                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>

                                        {{-- Address --}}
                                        <div class="col-md-8 mb-3">
                                            <div class="form-group form-group-default">
                                                <label for="address">Address</label>
                                                <textarea class="form-control @error('address') is-invalid @enderror" id="address" rows="1" name="address" placeholder="Address">{{ $user->address }}</textarea>
                                                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>


                                    </div>
                                    <div class="text-end my-2">
                                        <button type="submit" class="btn btn-success">Update Profile</button>
                                    </div>
                                </form>
                            </div>

                            {{-- Change Password Tab --}}
                            <div class="tab-pane" id="password" role="tabpanel">
                                <form method="post" action="{{ route('password.update') }}" class="mt-6">
                                    @csrf
                                    @method('put')

                                    <div class="row mt-3">
                                        {{-- Current Password --}}
                                        <div class="col-md-4 mb-3">
                                            <div class="form-group form-group-default">
                                                <label for="update_password_current_password"><span class="text-danger">*</span>Current Password</label>
                                                <input type="password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" id="update_password_current_password" name="current_password" placeholder="Enter Current Password" autocomplete="current-password">
                                                @error('current_password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>

                                        {{-- New Password --}}
                                        <div class="col-md-4 mb-3">
                                            <div class="form-group form-group-default">
                                                <label for="update_password_password"><span class="text-danger">*</span>New Password</label>
                                                <input type="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" id="update_password_password" name="password" placeholder="Enter New Password" autocomplete="new-password">
                                                @error('password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>

                                        {{-- Confirm New Password --}}
                                        <div class="col-md-4 mb-3">
                                            <div class="form-group form-group-default">
                                                <label for="update_password_password_confirmation"><span class="text-danger">*</span>Confirm New Password</label>
                                                <input type="password" class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror" id="update_password_password_confirmation" name="password_confirmation" placeholder="Enter Confirm New Password" autocomplete="new-password">
                                                @error('password_confirmation', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="text-end my-2">
                                        <button type="submit" class="btn btn-success">Update Password</button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@push('styles')
<style>
    .form-control[readonly] {
        background-color: #ffffff !important;
        opacity: 1;
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        let activeTabId = null;
        @if ($errors->updatePassword->any())
            activeTabId = '#password';
        @endif
        @if ($errors->any() && is_null($errors->updatePassword->messages()))
            activeTabId = '#profile';
        @endif
        @if (session('status') === 'password-updated')
            activeTabId = '#password';
        @elseif (session('status') === 'profile-updated')
            activeTabId = '#profile';
        @endif
        if (activeTabId) {
            const tabLink = $('a[href="' + activeTabId + '"]');
            if (tabLink.length) {
                tabLink.tab('show');
            }
        }
    });
</script>
@endpush
