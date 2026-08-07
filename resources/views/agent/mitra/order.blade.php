@extends('layouts.app')
@section('title', 'BLASTMU - Client Orders')
@section('page_title', 'CLIENT ORDERS')
@section('styles')
    <link href="{{ asset('assets/datatables.min.css') }}" rel="stylesheet">
@endsection

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-receipt mr-2 text-primary"></i>
        Client Orders
    </h1>
</div>

<div class="card shadow mb-4"
    style="border-radius:15px;border:none;overflow:hidden;">

    <div class="card-header py-3 bg-white border-bottom d-flex align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-list mr-1"></i>
            Daftar Client Orders
        </h6>
    </div>

    <div class="card-body">

        <div class="table-responsive">

        <table
            id="dataTable"
            class="table table-bordered table-hover mb-0"
            width="100%"
            cellspacing="0"
            style="border-radius:8px; overflow:hidden;">

                <thead>
                    <tr>
                        <th class="text-center">Nama</th>
                        <th>Pesan</th>
                        <th>Harga</th>
                        <th class="text-center">Jumlah</th>
                        <th>Komisi</th>
                        <th class="text-center">Status</th>
                        <th>Pendapatan</th>
                        <th>Tanggal Dibuat</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($orders as $order)

                    <tr>

                    <td>
                            <span class="font-weight-bold text-dark">
                                {{ $order->user->name ?? '-' }}
                            </span>
                        </td>

                        <td>
                            <span class="font-weight-bold text-dark">
                                {{ $order->message->name ?? '-' }}
                            </span>
                        </td>

                        <td>
                            <span class="font-weight-bold text-dark">
                                Rp {{ number_format($order->harga,0,',','.') }}
                            </span>
                        </td>

                        <td class="text-center">
                            <span class="badge badge-info">
                                {{ $order->jumlah }}
                            </span>
                        </td>

                        <td>
                            <span class="font-weight-bold text-dark">
                                Rp {{ number_format($order->komisi,0,',','.') }}
                            </span>
                        </td>

                        <td class="text-center">

                            @if($order->status=='success')

                                <span class="badge badge-success">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Success
                                </span>

                            @else

                                <span class="badge badge-warning">
                                    <i class="fas fa-clock mr-1"></i>
                                    {{ ucfirst($order->status) }}
                                </span>

                            @endif

                        </td>

                        <td>
                            <span class="font-weight-bold text-dark">
                                Rp {{ number_format($order->pendapatan,0,',','.') }}
                            </span>
                        </td>

                        <td>

                            <span class="text-secondary font-weight-bold"
                                style="font-size:.85rem;">

                                <i class="far fa-clock mr-1 text-primary"></i>

                                {{ $order->created_at->format('d M Y, H:i') }}

                            </span>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="8" class="text-center">
                            Data tidak tersedia.
                        </td>

                    </tr>

                    @endforelse

                </tbody>

                <tfoot>
        <tr class="summary-row">
            <td colspan="3" class="text-center font-weight-bold">
                TOTAL
            </td>

            <td class="text-center">
                <span class="badge badge-info">
                    {{ $totalJumlah }}
                </span>
            </td>

            <td class="font-weight-bold">
                Rp {{ number_format($totalKomisi,0,',','.') }}
            </td>

            <td class="text-center">-</td>

            <td class="font-weight-bold">
                Rp {{ number_format($totalPendapatan,0,',','.') }}
            </td>

            <td>-</td>
        </tr>
    </tfoot>

            </table>

        </div>

    </div>

</div>

@endsection

@section('scripts')

@section('scripts')
<script src="{{ asset('assets/js/datatables.min.js') }}"></script>

<script>
$(document).ready(function () {

    $('#dataTable').DataTable({
        language: {
            emptyTable: "Belum ada client order.",
            zeroRecords: "Data tidak ditemukan.",
            lengthMenu: "Tampilkan _MENU_ entri",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 entri",
            infoFiltered: "(disaring dari _MAX_ total entri)",
            search: "Cari:",
            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "Selanjutnya",
                previous: "Sebelumnya"
            }
        },
        order: [[7, "desc"]],
        pageLength: 10
    });

});
</script>
@endsection
@section('scripts')
    <script src="{{ asset('assets/js/datatables.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable({
                "language": {
                    "emptyTable": "Belum ada transaksi broadcast yang dilakukan.",
                    "zeroRecords": "Tidak ditemukan transaksi yang cocok.",
                    "lengthMenu": "Tampilkan _MENU_ entri",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                    "infoEmpty": "Menampilkan 0 sampai 0 dari 0 entri",
                    "infoFiltered": "(disaring dari _MAX_ total entri)",
                    "search": "Cari:",
                    "paginate": {
                        "first": "Pertama",
                        "last": "Terakhir",
                        "next": "Selanjutnya",
                        "previous": "Sebelumnya"
                    }
                },
                "order": [[0, "asc"]],
                "pageLength": 10
            });
        });
    </script>
@endsection
@section('title', 'BLASTMU - Client Orders')
@section('page_title', 'CLIENT ORDERS')

@section('styles')
    <link href="{{ asset('assets/datatables.min.css') }}" rel="stylesheet">
@endsection

@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-receipt mr-2 text-primary"></i>
        Client Orders
    </h1>
</div>

<div class="card shadow mb-4"
    style="border-radius:15px;border:none;overflow:hidden;">

    <div class="card-header py-3 bg-white border-bottom d-flex align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-list mr-1"></i>
            Daftar Client Orders
        </h6>
    </div>

    <div class="card-body">

        <div class="table-responsive">

        <table
            id="dataTable"
            class="table table-bordered table-hover mb-0"
            width="100%"
            cellspacing="0"
            style="border-radius:8px; overflow:hidden;">

                <thead>
                    <tr>
                        <th class="text-center">Nama</th>
                        <th>Pesan</th>
                        <th>Harga</th>
                        <th class="text-center">Jumlah</th>
                        <th>Komisi</th>
                        <th class="text-center">Status</th>
                        <th>Pendapatan</th>
                        <th>Tanggal Dibuat</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($orders as $order)

                    <tr>

                    <td>
                            <span class="font-weight-bold text-dark">
                                {{ $order->user->name ?? '-' }}
                            </span>
                        </td>

                        <td>
                            <span class="font-weight-bold text-dark">
                                {{ $order->message->name ?? '-' }}
                            </span>
                        </td>

                        <td>
                            <span class="font-weight-bold text-dark">
                                Rp {{ number_format($order->harga,0,',','.') }}
                            </span>
                        </td>

                        <td class="text-center">
                            <span class="badge badge-info">
                                {{ $order->jumlah }}
                            </span>
                        </td>

                        <td>
                            <span class="font-weight-bold text-dark">
                                Rp {{ number_format($order->komisi,0,',','.') }}
                            </span>
                        </td>

                        <td class="text-center">

                            @if($order->status=='success')

                                <span class="badge badge-success">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Success
                                </span>

                            @else

                                <span class="badge badge-warning">
                                    <i class="fas fa-clock mr-1"></i>
                                    {{ ucfirst($order->status) }}
                                </span>

                            @endif

                        </td>

                        <td>
                            <span class="font-weight-bold text-dark">
                                Rp {{ number_format($order->pendapatan,0,',','.') }}
                            </span>
                        </td>

                        <td>

                            <span class="text-secondary font-weight-bold"
                                style="font-size:.85rem;">

                                <i class="far fa-clock mr-1 text-primary"></i>

                                {{ $order->created_at->format('d M Y, H:i') }}

                            </span>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="8" class="text-center">
                            Data tidak tersedia.
                        </td>

                    </tr>

                    @endforelse

                </tbody>

                <tfoot>
        <tr class="summary-row">
            <td colspan="3" class="text-center font-weight-bold">
                TOTAL
            </td>

            <td class="text-center">
                <span class="badge badge-info">
                    {{ $totalJumlah }}
                </span>
            </td>

            <td class="font-weight-bold">
                Rp {{ number_format($totalKomisi,0,',','.') }}
            </td>

            <td class="text-center">-</td>

            <td class="font-weight-bold">
                Rp {{ number_format($totalPendapatan,0,',','.') }}
            </td>

            <td>-</td>
        </tr>
    </tfoot>

            </table>

        </div>

    </div>

</div>

@endsection

@section('scripts')

@section('scripts')
<script src="{{ asset('assets/js/datatables.min.js') }}"></script>

<script>
$(document).ready(function () {

    $('#dataTable').DataTable({
        language: {
            emptyTable: "Belum ada client order.",
            zeroRecords: "Data tidak ditemukan.",
            lengthMenu: "Tampilkan _MENU_ entri",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 entri",
            infoFiltered: "(disaring dari _MAX_ total entri)",
            search: "Cari:",
            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "Selanjutnya",
                previous: "Sebelumnya"
            }
        },
        order: [[7, "desc"]],
        pageLength: 10
    });

});
</script>
@endsection
@section('scripts')
    <script src="{{ asset('assets/js/datatables.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable({
                "language": {
                    "emptyTable": "Belum ada transaksi broadcast yang dilakukan.",
                    "zeroRecords": "Tidak ditemukan transaksi yang cocok.",
                    "lengthMenu": "Tampilkan _MENU_ entri",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                    "infoEmpty": "Menampilkan 0 sampai 0 dari 0 entri",
                    "infoFiltered": "(disaring dari _MAX_ total entri)",
                    "search": "Cari:",
                    "paginate": {
                        "first": "Pertama",
                        "last": "Terakhir",
                        "next": "Selanjutnya",
                        "previous": "Sebelumnya"
                    }
                },
                "order": [[0, "asc"]],
                "pageLength": 10
            });
        });
    </script>
@endsection
@endsection