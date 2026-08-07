@extends('layouts.app')

@section('title', 'BLASTMU - Client')
@section('page_title', 'CLIENT')
@section('styles')
    <link href="{{ asset('assets/datatables.min.css') }}" rel="stylesheet">
    <style>
        .table th {
            background-color: #f8f9fc;
            color: #4e73df;
            font-weight: 700;
            border-top: none !important;
        }
        .badge {
            font-size: 0.85rem;
            padding: 0.35em 0.65em;
            border-radius: 0.35rem;
        }
        .badge-success {
            background-color: #1cc88a;
            color: white;
        }
        .badge-warning {
            background-color: #f6c23e;
            color: white;
        }
        .badge-info {
            background-color: #36b9cc;
            color: white;
        }
    </style>
@endsection
@section('content')
<div class="container-fluid">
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

    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Data Client</h6>
                <a href="{{ route('agent.mitra.create') }}" class="btn btn-success">
                    Create
                </a>
            </div>

            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0" id="userTable">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Phone Number</th>
                                <th>Role</th>
                                <th>Address</th>
                                <th>Agent ID</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($user as $u)
                                <tr>
                                    <td>{{ $u->name }}</td>
                                    <td>{{ $u->phone_number }}</td>
                                    <td>{{ $u->role }}</td>
                                    <td>{{ $u->address }}</td>
                                    <td>{{ $u->agent_id }}</td>
                                    <td>
                                        <a href="{{ route('agent.mitra.agents.edit', $u->id) }}" class="btn btn-info btn-sm">
                                            Detail
                                        </a>
                                        <form action="{{ route('agent.mitra.destroy', $u->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus user?')">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        Tidak ada client untuk agent ini
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- Page level plugins -->
<script src="{{ asset('assets/chart.js/Chart.min.js') }}"></script>

<!-- table list -->
<script src="{{ asset('assets/js/datatables.js') }}"></script>
<script src="{{ asset('assets/js/datatables.min.js') }}"></script>

<!-- table search -->
<script src="{{ asset('assets/js/search.js') }}"></script>

<!-- Page level custom scripts -->
<script src="{{ asset('assets/js/demo/chart-area-demo.js') }}"></script>
<script src="{{ asset('assets/js/demo/chart-pie-demo.js') }}"></script>
@endsection