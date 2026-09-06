@extends('layouts.admin')

@section('title', 'Roles')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <!-- create role modal -->
            <div class="modal fade" id="createRoleModal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold"><i class='bx bx-edit bx-tada'></i> Create Role</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form method="POST" action="{{ route('roles.store') }}">
                            @csrf
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="form-label"><span class="text-danger">*</span>Role Name</label>
                                            <input name="name" type="text" class="form-control" placeholder="Enter Role Name" value="{{ old('name') }}">
                                            @error('name')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-warning me-2" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-info">Create Role</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- create role modal -->

            <!-- edit role modal -->
            @foreach($roles as $role)
            <div class="modal fade" id="editRoleModal{{ $role->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold"><i class='bx bx-edit bx-tada'></i> Edit Role</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form method="POST" action="{{ route('roles.update', $role->id) }}">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="_role_id" value="{{ $role->id }}">
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="form-label"><span class="text-danger">*</span>Role Name</label>
                                            <input name="name" type="text" class="form-control" value="{{ $role->name }}">
                                            @error('name')<span class="text-danger">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-warning me-2" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-info">Update Role</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
            <!-- edit role modal -->

            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center justify-content-between">
                            <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada'></i> Roles</h4>
                            @can('role-create')
                            <a href="#" data-bs-toggle="modal" data-bs-target="#createRoleModal" class="btn btn-label-secondary btn-round">Create Role</a>
                            @endcan
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="add-row" class="display table table-striped table-hover basic-datatables">
                                <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th>Role</th>
                                        <th class="text-center">Permissions</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($roles as $index => $role)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $role->name }}</td>
                                        <td class="text-center" style="max-width: 300px;">
                                            <div class="d-flex flex-wrap gap-1 align-items-center justify-content-center">
                                                @forelse($role->permissions as $permission)
                                                    <span class="badge" style="background:rgba(74,144,217,0.1);color:#4A90D9;font-weight:500;padding:3px 8px;border-radius:4px;font-size:11px;white-space:nowrap;">
                                                        {{ ucwords(str_replace('-', ' ', $permission->name)) }}
                                                    </span>
                                                @empty
                                                    <span style="color:#94a3b8">—</span>
                                                @endforelse
                                                @can('role-assign-permissions')
                                                <a href="{{ route('roles.permissions', $role->id) }}" class="ms-1" title="Assign Permissions">
                                                    <i class='bx bxs-edit' style="color:#4A90D9;font-size:14px;"></i>
                                                </a>
                                                @endcan
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <div class="form-button-action">
                                                @can('role-edit')
                                                <button type="button" data-bs-toggle="modal" data-bs-target="#editRoleModal{{ $role->id }}" class="btn btn-link btn-success btn-lg p-0 me-2">
                                                    <i class='bx bxs-edit'></i>
                                                </button>
                                                @endcan
                                                @can('role-delete')
                                                <form action="{{ route('roles.destroy', $role->id) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-link btn-danger btn-lg p-0 delete_sweet_alert">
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
@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        @if ($errors->any())
            const failedRoleId = "{{ old('_role_id') }}";
            if (failedRoleId) {
                const modalId = '#editRoleModal' + failedRoleId;
                $(modalId).modal('show');
            } else {
                $('#createRoleModal').modal('show');
            }
        @endif
    });
</script>
@endpush
