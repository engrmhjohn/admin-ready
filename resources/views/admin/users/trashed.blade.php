@extends('layouts.admin')
@section('title', 'User Trashed')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header project-details-card-header">
                        <div class="d-flex align-items-center justify-content-between">
                            <h4 class="project-details-card-header-title"><i class='bx bx-list-ul bx-tada' ></i>Trashed Users</h4>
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
                                                        <img src="{{ asset($user->image) }}" class="border border-dark rounded me-2" width="50px" height="50px">
                                                        @else
                                                        <img src="{{ asset('admin/assets/img/profile.jpg') }}" class="border border-dark rounded me-2" width="50px" height="50px">
                                                        @endif
                                                        <span>{{ $user->name }}</span>
                                                    </td>
                                                    <td>{{ $user->username }}</td>
                                                    <td>{{ $user->email }}</td>
                                                    <td>{{ $user->phone }}</td>
                                                    <td>
                                                        @foreach($user->roles as $role)
                                                            <span class="badge badge-secondary text-white mx-1">{{ $role->name }}</span>
                                                        @endforeach
                                                    </td>
                                                    <td class="text-end">
                                                        <div class="form-button-action">
                                                            @if ($user->deleted_at)
                                                            @can('user-restore')
                                                            <form action="{{ route('users.restore', $user->id) }}" method="POST" style="display: inline;">
                                                                @csrf
                                                                @method('PUT')
                                                                <button type="submit" title="Restore" class="btn btn-link btn-success btn-lg p-0 restore_sweet_alert">
                                                                    <i class='bx bx-revision'></i> Restore
                                                                </button>
                                                            </form>
                                                            @endcan
                                                            @endif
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
