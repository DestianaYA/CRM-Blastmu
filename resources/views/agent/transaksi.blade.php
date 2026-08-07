@extends('layouts.app')

@section('title', 'BLASTMU - Transaksi')
@section('page_title', 'Transaksi')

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
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-receipt mr-2 text-primary"></i>Riwayat Transaksi Order
        </h1>
    </div>

    <div class="card shadow mb-4" style="border-radius: 15px; border: none; overflow: hidden;">
        <div class="card-header py-3 bg-white border-bottom d-flex align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list mr-1"></i> Daftar Transaksi Anda
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0" style="border-radius: 8px; overflow: hidden;">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">No</th>
                            <th>Nama Pesan</th>
                            <th>Isi Pesan</th>
                            <th>Harga (Unit)</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-center">Status</th>
                            <th>Waktu Kirim</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $index => $order)
                            <tr>
                                <td class="text-center font-weight-bold text-secondary">{{ $index + 1 }}</td>
                                <td>
                                    <span class="font-weight-bold text-dark">{{ $order->message?->name ?? 'Pesan Terhapus' }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="text-truncate mr-2 d-inline-block text-muted" style="max-width: 150px; font-size: 0.85rem;" title="{{ $order->message?->message ?? '-' }}">
                                            {{ $order->message?->message ?? '-' }}
                                        </span>
                                        <button type="button" class="btn btn-sm btn-outline-primary py-0.5 px-2 font-weight-bold d-flex align-items-center" data-toggle="modal" data-target="#messageModal{{ $order->id }}" style="font-size: 0.75rem; border-radius: 6px;">
                                            <i class="fas fa-eye mr-1"></i>Detail
                                        </button>
                                    </div>

                                    <!-- WhatsApp Styled Modal Detail Pesan -->
                                    <div class="modal fade" id="messageModal{{ $order->id }}" tabindex="-1" role="dialog" aria-labelledby="messageModalLabel{{ $order->id }}" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                            <div class="modal-content shadow-lg" style="border-radius: 20px; border: none; overflow: hidden;">
                                                <div class="modal-header text-white" style="background: linear-gradient(135deg, #25D366 0%, #128C7E 100%); border: none; padding: 16px 20px;">
                                                    <h5 class="modal-title font-weight-bold d-flex align-items-center" id="messageModalLabel{{ $order->id }}" style="font-size: 1.1rem;">
                                                        <i class="fab fa-whatsapp mr-2" style="font-size: 1.3rem;"></i>Detail Pesan Broadcast
                                                    </h5>
                                                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.8; outline: none;">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body" style="background-color: #efeae2; padding: 24px; position: relative;">
                                                    <!-- WhatsApp Chat Container -->
                                                    <div class="d-flex flex-column align-items-center">
                                                        <div class="text-center mb-3">
                                                            <span class="badge bg-white text-secondary shadow-sm px-3 py-1.5 font-weight-bold" style="border-radius: 10px; font-size: 0.75rem; letter-spacing: 0.5px;">
                                                                {{ \Carbon\Carbon::parse($order->time)->format('d M Y') }}
                                                            </span>
                                                        </div>
                                                        <div class="shadow-sm p-3 position-relative mb-2 align-self-start" style="background-color: #ffffff; border-radius: 0 15px 15px 15px; max-width: 90%; min-width: 200px; font-size: 0.95rem; line-height: 1.5; color: #303030;">
                                                            <!-- Triangle Bubble Tail -->
                                                            <div class="position-absolute" style="width: 0; height: 0; border-top: 0px solid transparent; border-bottom: 12px solid transparent; border-right: 12px solid #ffffff; left: -10px; top: 0;"></div>
                                                            
                                                            <div class="font-weight-bold text-success mb-2" style="font-size: 0.8rem; border-bottom: 1px solid #f2f2f2; padding-bottom: 4px;">
                                                                <i class="fas fa-bullhorn mr-1" style="font-size: 0.75rem;"></i>{{ $order->message?->name ?? 'Pesan' }}
                                                            </div>
                                                            <div class="text-dark" style="white-space: pre-wrap; word-break: break-word;">{!! e($order->message?->message ?? '-') !!}</div>
                                                            <div class="text-right text-muted mt-2 d-flex align-items-center justify-content-end" style="font-size: 0.7rem;">
                                                                <span>{{ \Carbon\Carbon::parse($order->time)->format('H:i') }}</span>
                                                                <i class="fas fa-check-double text-info ml-1.5" style="font-size: 0.75rem;"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer bg-light py-2 px-3" style="border: none;">
                                                    <button type="button" class="btn btn-secondary btn-sm font-weight-bold px-3 py-1.5" data-dismiss="modal" style="border-radius: 8px;">Tutup</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-dark font-weight-bold">Rp {{ number_format($order->harga, 0, ',', '.') }}</span>
                                    <small class="text-muted d-block" style="font-size: 0.75rem;">
                                        Total: Rp {{ number_format($order->harga * $order->jumlah, 0, ',', '.') }}
                                    </small>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-info font-weight-bold">{{ $order->jumlah }}</span>
                                </td>
                                <td class="text-center">
                                    @if($order->status === 'success')
                                        <span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i>Success</span>
                                    @else
                                        <span class="badge badge-warning"><i class="fas fa-clock mr-1"></i>{{ ucfirst($order->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="text-secondary font-weight-bold" style="font-size: 0.85rem;">
                                        <i class="far fa-clock mr-1 text-primary"></i>
                                        {{ \Carbon\Carbon::parse($order->time)->format('d M Y, H:i') }}
                                    </span>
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