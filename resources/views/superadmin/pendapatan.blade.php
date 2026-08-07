@extends('layouts.app')

@section('title', 'Pendapatan - Superadmin')
@section('page_title', 'Pendapatan')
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
<!-- Form Filter -->
<div class="d-flex justify-content-end align-items-center mb-4">
    <select class="form-control w-auto" id="dateFilter">
        <option value="">Semua Periode</option>
        <option value="1">1 Hari</option>
        <option value="7">7 Hari</option>
        <option value="30">1 Bulan</option>
        <option value="365">1 Tahun</option>
    </select>
</div>
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        </div>
    </div>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Pendapatan Platform</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
            <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Total Transaksi</th>
                            <th>Total Item</th>
                            <th>Omset</th>
                            <th>Komisi Agent</th>
                            <th>Profit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rekap as $tanggal => $data)
                        <tr>
                            <td>{{ $tanggal }}</td>
                            <td>{{ $data['total_transaksi'] }}</td>
                            <td>{{ $data['total_item'] }}</td>
                            <td>Rp {{ number_format($data['omset'], 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($data['komisi'], 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($data['profit'], 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data</td>
                        </tr>
                        @endforelse
                    </tbody>

                    <tfoot>
                        <tr class="fw-bold">
                            <td>Total</td>
                            <td>{{ collect($rekap)->sum('total_transaksi') }}</td>
                            <td>{{ collect($rekap)->sum('total_item') }}</td>
                            <td>Rp {{ number_format(collect($rekap)->sum('omset'), 0, ',', '.') }}</td>
                            <td>Rp {{ number_format(collect($rekap)->sum('komisi'), 0, ',', '.') }}</td>
                            <td>Rp {{ number_format(collect($rekap)->sum('profit'), 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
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
