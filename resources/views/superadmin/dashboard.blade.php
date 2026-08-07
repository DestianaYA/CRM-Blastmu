@extends('layouts.app')

@section('title', 'Transaksi - Superadmin')
@section('page_title', 'Dashboard')

@section('content')

{{-- Filter --}}
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <select class="form-control" id="dashboardType" style="width:180px;">
            <option value="pendapatan">Pendapatan</option>
            <option value="pengguna">Pengguna</option>
        </select>
    </div>

    <div>
        <select class="form-control" id="dateFilter" style="width:180px;">
            <option value="">Semua Periode</option>
            <option value="1">1 Hari</option>
            <option value="7">7 Hari</option>
            <option value="30">1 Bulan</option>
            <option value="365">1 Tahun</option>
        </select>
    </div>

</div>

<script>
const rekap = @json($rekap);

const summary = {
    transaksi: {{ $totalTransaksi }},
    item: {{ $totalItem }},
    omset: {{ $totalOmset }},
    komisi: {{ $totalKomisi }},
    profit: {{ $totalProfit }}
};

const userGrowth = @json($userGrowth);
</script>

{{-- ==================== DASHBOARD PENGGUNA ==================== --}}
<div id="penggunaDashboard" style="display:none;">

    {{-- Ringkasan Pengguna --}}
    <div class="row mb-4">

        <div class="col-md-4">
            <div class="card border-left-primary shadow">
                <div class="card-body">
                    <h6>Total User</h6>
                    <h3>{{ $totalUser }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-left-success shadow">
                <div class="card-body">
                    <h6>Total Agent</h6>
                    <h3>{{ $totalAgent }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-left-info shadow">
                <div class="card-body">
                    <h6>Total Client</h6>
                    <h3>{{ $totalClient }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Grafik Pengguna --}}
    <div class="card shadow">
        <div class="card-header">
            <h6 class="font-weight-bold text-primary">
                Grafik Pertambahan Pengguna
            </h6>
        </div>

        <div class="card-body" style="height:420px;">
    <canvas id="userGrowthChart"></canvas>
</div>
    </div>

</div>

{{-- ==================== DASHBOARD PENDAPATAN ==================== --}}
<div id="pendapatanDashboard">

    {{-- Grafik Pendapatan --}}
    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Grafik Pendapatan
            </h6>
        </div>

        <div class="card-body">
            <canvas id="incomeChart" height="100"></canvas>
        </div>

    </div>

    {{-- Ringkasan --}}
    <div class="row mb-4">

        <div class="col-xl col-md-6 mb-3">
            <div class="card border-left-primary shadow h-100">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                        Total Transaksi
                    </div>
                    <div class="h4 mb-0 font-weight-bold">
                        {{ number_format($totalTransaksi) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl col-md-6 mb-3">
            <div class="card border-left-success shadow h-100">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        Total Item
                    </div>
                    <div class="h4 mb-0 font-weight-bold">
                        {{ number_format($totalItem) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl col-md-6 mb-3">
            <div class="card border-left-info shadow h-100">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                        Omset
                    </div>
                    <div class="h5 mb-0 font-weight-bold">
                        Rp {{ number_format($totalOmset, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl col-md-6 mb-3">
            <div class="card border-left-warning shadow h-100">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                        Komisi Agent
                    </div>
                    <div class="h5 mb-0 font-weight-bold">
                        Rp {{ number_format($totalKomisi, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl col-md-6 mb-3">
            <div class="card border-left-danger shadow h-100">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                        Profit
                    </div>
                    <div class="h5 mb-0 font-weight-bold">
                        Rp {{ number_format($totalProfit, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Grafik Bawah --}}
    <div class="row">

        <div class="col-lg-6 mb-4">
            <div class="card shadow h-100">

                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Total Transaksi & Item
                    </h6>
                </div>

                <div class="card-body">
                    <canvas id="transactionChart"></canvas>
                </div>

            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card shadow h-100">

                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Komposisi Pendapatan
                    </h6>
                </div>

                <div class="card-body">
                    <canvas id="profitChart"></canvas>
                </div>

            </div>
        </div>

    </div>

</div>

<script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>
<script src="{{ asset('assets/js/filter.js') }}"></script>
<script src="{{ asset('assets/js/chart.js') }}"></script>

@endsection