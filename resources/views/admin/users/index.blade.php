@extends('layouts.admin')
@section('title', 'User')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <!-- create user modal -->
            <div class="modal fade" id="createUserModal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold"><i class='bx bx-edit bx-tada' ></i> Create User</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form method="POST" action="{{ route('users.store') }}">
                            @csrf
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label"><span class="text-danger">*</span>Name</label>
                                            <input name="name" type="text" class="form-control" placeholder="Enter Name" value="{{ old('name') }}">
                                            @error('name')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label"><span class="text-danger">*</span>Username</label>
                                            <input name="username" type="text" class="form-control" placeholder="Enter Username" value="{{ old('username') }}">
                                            @error('username')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Phone</label>
                                            <input name="phone" type="text" class="form-control" placeholder="Enter Phone" value="{{ old('phone') }}">
                                            @error('phone')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label"><span class="text-danger">*</span>Email</label>
                                            <input name="email" type="email" class="form-control" placeholder="Enter Email" value="{{ old('email') }}">
                                            @error('email')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label"><span class="text-danger">*</span>Password</label>
                                            <input name="password" type="password" class="form-control" placeholder="Enter Password" value="{{ old('password') }}">
                                            @error('password')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label"><span class="text-danger">*</span>Status</label>
                                            <select name="status" class="form-control">
                                                <option value="1">Active</option>
                                                <option value="0">Inactive</option>
                                            </select>
                                            @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="form-label"><span class="text-danger">*</span>Roles</label>
                                            <select name="roles[]" class="form-control" multiple>
                                                @foreach($roles as $role)
                                                    <option value="{{ $role->name }}">{{ $role->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('roles')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-warning me-2" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-info">Create User</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- create user modal -->

            <!-- edit user modal -->
            @foreach($users as $user)
            <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold"><i class='bx bx-edit bx-tada' ></i> Edit User</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form method="POST" action="{{ route('users.update', $user->id) }}">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="_user_id" value="{{ $user->id }}">
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label"><span class="text-danger">*</span>Name</label>
                                            <input name="name" type="text" class="form-control" value="{{ $user->name }}">
                                            @error('name')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label"><span class="text-danger">*</span>Username</label>
                                            <input name="username" type="text" class="form-control" value="{{ $user->username }}">
                                            @error('username')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Phone</label>
                                            <input name="phone" type="text" class="form-control" value="{{ $user->phone }}">
                                            @error('phone')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label"><span class="text-danger">*</span>Email</label>
                                            <input name="email" type="email" class="form-control" value="{{ $user->email }}">
                                            @error('email')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="form-label"><span class="text-danger">*</span>Roles</label>
                                            <select name="roles[]" class="form-control multipleSelect2" multiple>
                                                @foreach($roles as $role)
                                                    <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>{{ $role->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('roles')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-warning me-2" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-info">Update User</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
            <!-- edit user modal -->

            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center justify-content-between">
                            <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada' ></i> Users</h4>
                            @can('user-create')
                            <a href="#" data-bs-toggle="modal" data-bs-target="#createUserModal" class="btn btn-label-secondary btn-round">Create User</a>
                            @endcan
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <div id="add-row_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <table id="add-row" class="display table table-striped table-hover basic-datatables" role="grid" aria-describedby="add-row_info">
                                            <thead class="">
                                                <tr>
                                                    <th>Sl</th>
                                                    <th>Name</th>
                                                    <th>Username</th>
                                                    <th>Email</th>
                                                    <th>Email Verified</th>
                                                    <th>Phone</th>
                                                    <th>Roles</th>
                                                    <th class="text-end">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($users as $key => $user)
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td class="d-flex align-items-center">
                                                        @if($user->image)
                                                        <img src="{{ asset($user->image) }}" class=" rounded me-2" width="50px" height="50px">
                                                        @else
                                                        <img src="{{ asset('admin/assets/img/profile.jpg') }}" class=" rounded me-2" width="50px" height="50px">
                                                        @endif
                                                        <span>{{ $user->name }}</span>
                                                    </td>
                                                    <td>{{ $user->username }}</td>
                                                    <td>{{ $user->email }}</td>
                                                    <td>
                                                        @can('user-toggle')
                                                        <form action="{{ route('users.toggle-email-verification', $user->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('PATCH')
                                                            @if($user->hasVerifiedEmail())
                                                                <button type="submit" class="btn btn-sm p-0 border-0 bg-transparent" title="Click to mark email unverified">
                                                                    <span class="badge badge-success-soft"><i class='bx bx-check-circle me-1'></i> Verified</span>
                                                                </button>
                                                            @else
                                                                <button type="submit" class="btn btn-sm p-0 border-0 bg-transparent" title="Click to mark email verified">
                                                                    <span class="badge badge-warning-soft"><i class='bx bx-time-five me-1'></i> Unverified</span>
                                                                </button>
                                                            @endif
                                                        </form>
                                                        @else
                                                            @if($user->hasVerifiedEmail())
                                                                <span class="badge badge-success-soft"><i class='bx bx-check-circle me-1'></i> Verified</span>
                                                            @else
                                                                <span class="badge badge-warning-soft"><i class='bx bx-time-five me-1'></i> Unverified</span>
                                                            @endif
                                                        @endcan
                                                    </td>
                                                    <td>{{ $user->phone }}</td>
                                                    <td>
                                                        @foreach($user->roles as $role)
                                                            <span class="badge badge-primary-soft mx-1">{{ $role->name }}</span>
                                                        @endforeach
                                                    </td>
                                                    <td class="text-end">
                                                        <div class="form-button-action">
                                                            @if(auth()->user()->is_superadmin && !session('impersonator_id'))
                                                            <a href="{{ route('users.impersonate', $user->id) }}" class="btn-action btn-action-info" title="Login as {{ $user->name }}">
                                                                <i class='bx bx-log-in-circle'></i>
                                                            </a>
                                                            @endif
                                                            @can('user-toggle')
                                                            <form action="{{ route('users.toggle-status', $user->id) }}" method="POST">
                                                                @csrf
                                                                @method('PATCH')
                                                                <div class="form-check form-switch p-0">
                                                                    <input class="form-check-input toggle_sweet_alert" type="checkbox" role="switch" {{ $user->status ? 'checked' : '' }} onchange="this.form.submit()" title="Toggle Status">
                                                                </div>
                                                            </form>
                                                            @endcan
                                                            @can('user-edit')
                                                            <button type="button" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $user->id }}" class="btn-action btn-action-success" title="Edit User">
                                                                <i class='bx bxs-edit'></i>
                                                            </button>
                                                            @endcan
                                                            @can('user-delete')
                                                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display: inline;">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn-action btn-action-danger delete_sweet_alert" title="Delete User">
                                                                    <i class='bx bx-trash-alt'></i>
                                                                </button>
                                                            </form>
                                                            @endcan
                                                        </div>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize Select2 for all select elements with class 'multipleSelect2'
        $('.multipleSelect2').select2({
            placeholder: "Select roles",
            allowClear: true,
            width: '100%',
            theme: 'bootstrap'
        });

        // Reinitialize Select2 when modals are shown (for dynamic modals)
        $('#createUserModal').on('shown.bs.modal', function () {
            $(this).find('select[name="roles[]"]').select2({
                placeholder: "Select roles",
                allowClear: true,
                width: '100%',
                theme: 'bootstrap'
            });
        });

        // For edit modals
        @foreach($users as $user)
        $('#editUserModal{{ $user->id }}').on('shown.bs.modal', function () {
            $(this).find('.multipleSelect2').select2({
                placeholder: "Select roles",
                allowClear: true,
                width: '100%',
                theme: 'bootstrap'
            });
        });
        @endforeach
    });
</script>
<script>
    $(document).ready(function() {
        @if ($errors->any())
            const failedUserId = "{{ old('_user_id') }}";
            if (failedUserId) {
                const modalId = '#editUserModal' + failedUserId;
                $(modalId).modal('show');
            } else {
                $('#createUserModal').modal('show');
            }
        @endif
    });
</script>
@endpush
