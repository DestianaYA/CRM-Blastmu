@extends('layouts.app')

@section('title', 'Daftar Pengguna - Superadmin')
@section('page_title', 'Pengguna')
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
   <!-- Form Search + Filter -->
<div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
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
<!-- Filter -->
<div class="d-flex align-items-center">
<select class="form-control mr-2" id="roleFilter">
    <option value="">Agent & Client</option>
    <option value="agent">Agent</option>
    <option value="client">Client</option>
</select>

<select class="form-control" id="dateFilter">
    <option value="">Semua Periode</option>
    <option value="1">1 Hari</option>
    <option value="7">7 Hari</option>
    <option value="30">1 Bulan</option>
    <option value="365">1 Tahun</option>
</select>
</div>

</div>
        </div>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Aktivitas Terakhir Pengguna</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
             <table class="table table-bordered"id="userTable">
             <thead>
                <tr>
                    <th>Nama</th>
                    <th>Role</th>
                    <th>Nama Pesan</th>
                    <th>Isi Pesan</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
                    <tbody>
                        @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>

                            <td>
                                <span class="">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>

                            <td>
                                <span class="font-weight-bold">
                                    {{ $user->latestOrder?->message?->name ?? 'Pesan Terhapus' }}
                                </span>
                            </td>

                            <td>
                                @if($user->latestOrder && $user->latestOrder->message)
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-truncate mr-2 d-inline-block"
                                            style="max-width:180px"
                                            title="{{ $user->latestOrder->message->message }}">
                                            {{ $user->latestOrder->message->message }}
                                        </span>

                                        <button class="btn btn-sm btn-outline-primary"
                                            data-toggle="modal"
                                            data-target="#messageModal{{ $user->id }}">
                                            <i class="fas fa-eye"></i> Detail
                                        </button>
                                    </div>

                                    <!-- Modal Detail -->
                                    <div class="modal fade"
                                        id="messageModal{{ $user->id }}"
                                        tabindex="-1"
                                        role="dialog">

                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content shadow-lg"
                                                style="border-radius:20px;overflow:hidden;">

                                                <div class="modal-header text-white"
                                                    style="background:linear-gradient(135deg,#25D366,#128C7E);">

                                                    <h5 class="modal-title">
                                                        <i class="fab fa-whatsapp mr-2"></i>
                                                        Detail Pesan Broadcast
                                                    </h5>

                                                    <button type="button"
                                                        class="close text-white"
                                                        data-dismiss="modal">
                                                        <span>&times;</span>
                                                    </button>
                                                </div>

                                                <div class="modal-body"
                                                    style="background:#efeae2;">

                                                    <div class="text-center mb-3">
                                                        <span class="badge bg-white text-secondary">
                                                            {{ optional($user->latestOrder->created_at)->format('d M Y') }}
                                                        </span>
                                                    </div>

                                                    <div class="shadow-sm p-3"
                                                        style="background:#fff;border-radius:15px;">

                                                        <div class="font-weight-bold text-success mb-2">
                                                            {{ $user->latestOrder->message->name }}
                                                        </div>

                                                        <div style="white-space:pre-wrap;">
                                                            {!! nl2br(e($user->latestOrder->message->message)) !!}
                                                        </div>

                                                        <div class="text-right text-muted mt-2">
                                                            {{ optional($user->latestOrder->created_at)->format('H:i') }}
                                                            <i class="fas fa-check-double text-info"></i>
                                                        </div>

                                                    </div>

                                                </div>

                                                <div class="modal-footer">
                                                    <button class="btn btn-secondary"
                                                        data-dismiss="modal">
                                                        Tutup
                                                    </button>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                {{ $user->latestOrder?->created_at?->format('d-m-Y H:i') ?? '-' }}
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Data pengguna tidak ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')

<!-- search -->
<script src="{{ asset('assets/js/search2.js') }}"></script>

<!-- search -->
<script src="{{ asset('assets/js/filter.js') }}"></script>
