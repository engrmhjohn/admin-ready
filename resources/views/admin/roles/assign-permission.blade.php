@extends('layouts.admin')
@section('title', 'Assign Permissions')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <form action="{{ route('roles.assign-permissions', $role->id) }}" method="POST">
                    @csrf
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="project-details-card-header-title">
                                    <i class='bx bx-edit bx-tada'></i> Permissions for {{ $role->name }}
                                </h4>
                                <a href="{{ route('roles.index') }}" class="btn btn-label-secondary btn-round"><i class="fas fa-arrow-left"></i> Back</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                @foreach($permissions as $group => $groupPermissions)
                                <div class="col-md-3">
                                    <div class="card bg-secondary-subtle h-100">
                                        <div class="card-header d-flex justify-content-between align-items-center rounded-top-3 py-2 px-3" style="background:#e8f0fe;">
                                            <h5 class="m-0 text-capitalize fs-6" style="color:#1a3a5c;">{{ $group }}</h5>
                                            <div class="d-flex align-items-center gap-1">
                                                <label class="small m-0" for="check-all-{{ $group }}" style="color:#1a3a5c;">All</label>
                                                <input type="checkbox" class="check-all form-check-input m-0" id="check-all-{{ $group }}" style="cursor:pointer;">
                                            </div>
                                        </div>
                                        <div class="card-body p-2">
                                            @foreach($groupPermissions as $permission)
                                            <div class="form-check d-flex align-items-center gap-2 px-2 py-1 m-0">
                                                <input class="form-check-input permission-checkbox m-0" type="checkbox"
                                                    name="permissions[]" value="{{ $permission->name }}"
                                                    id="permission-{{ $permission->id }}"
                                                    {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}
                                                    style="cursor:pointer;">
                                                <label class="form-check-label text-capitalize small m-0" for="permission-{{ $permission->id }}" style="cursor:pointer;">
                                                    {{ str_replace('-', ' ', explode('-', $permission->name, 2)[1]) }}
                                                </label>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @can('role-assign-permissions')
                        <div class="card-footer d-flex justify-content-end">
                            <button type="submit" class="btn btn-info">Assign Permissions</button>
                        </div>
                        @endcan
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Check all permissions in a group when "All" is checked
        $('.check-all').change(function() {
            const groupId = $(this).attr('id').replace('check-all-', '');
            const isChecked = $(this).is(':checked');

            $(this).closest('.card').find('.permission-checkbox').prop('checked', isChecked);
        });

        // Uncheck "All" if any permission in group is unchecked
        $('.permission-checkbox').change(function() {
            const card = $(this).closest('.card');
            const allChecked = card.find('.permission-checkbox:not(:checked)').length === 0;
            card.find('.check-all').prop('checked', allChecked);
        });

        // Initialize "All" checkboxes based on current state
        $('.card').each(function() {
            const allChecked = $(this).find('.permission-checkbox:not(:checked)').length === 0;
            $(this).find('.check-all').prop('checked', allChecked);
        });
    });
</script>
@endpush
@endsection
