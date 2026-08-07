@extends('layouts.app')

@section('title', 'BLASTMU - Top Up')
@section('page_title', 'Top Up')

@section('content')
    <h1 class="h3 mb-2 text-gray-800">Tables</h1>
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topups as $index => $topup)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>Rp {{ number_format($topup->nominal, 0, ',', '.') }}</td>
                                <td>
                                    @if($topup->status == 'success')
                                        <span class="badge bg-success text-white">Success</span>
                                    @elseif($topup->status == 'pending')
                                        <span class="badge bg-warning text-white">Pending</span>
                                    @else
                                        <span class="badge bg-danger text-white">Failed</span>
                                    @endif
                                </td>
                                <td>{{ $topup->created_at->format('d-m-Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">Belum ada data top up</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection