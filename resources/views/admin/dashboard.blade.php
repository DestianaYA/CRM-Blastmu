@extends('layouts.app')

@section('title', 'Users - Admin')

@section('content')
    <!-- Form Search -->
    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 mb-4 mw-100 navbar-search">
        <div class="input-group">
            <input type="text" class="form-control bg-light border-0 small"
                placeholder="Search for..." aria-label="Search"
                aria-describedby="basic-addon2" id="searchInput">

            <div class="input-group-append">
                <button class="btn btn-form" type="button" id="searchButton">
                    <i class="fas fa-search fa-sm"></i>
                </button>
            </div>
        </div>
    </form>
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">User List</h6>
        <a href="{{ route('DataUser') }}" class="btn btn-sm btn-primary shadow-sm font-weight-bold px-3 py-2" style="border-radius: 8px;">
            <i class="fas fa-user-plus mr-1"></i> Create User
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="userTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Phone Number</th>
                        <th>Role</th>
                        <th>Address</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->phone_number }}</td>
                        <td>
                            @if($user->role === 'superadmin')
                                <span class="badge badge-danger">Superadmin</span>
                            @elseif($user->role === 'admin')
                                <span class="badge badge-warning">Admin</span>
                            @elseif($user->role === 'agent')
                                <span class="badge badge-primary">Agent</span>
                            @else
                                <span class="badge badge-secondary">Client</span>
                            @endif
                        </td>
                        <td>{{ $user->address }}</td>
                        <td>
                            <a href="{{ route('admin.edit', $user->id) }}" class="btn btn-sm btn-info font-weight-bold px-3" style="border-radius: 8px;">
                                <i class="fas fa-edit mr-1"></i> Detail
                            </a>
                            <form action="{{ route('admin.destroy', $user->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger font-weight-bold px-3" style="border-radius: 8px;" onclick="return confirm('Are you sure you want to delete this user?');">
                                    <i class="fas fa-trash-alt mr-1"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')

<script src="{{ asset('assets/js/search2.js') }}"></script>
<!-- Page level plugins -->
<script src="{{ asset('assets/js/datatables.js') }}"></script>
<script src="{{ asset('assets/js/datatables.min.js') }}"></script>