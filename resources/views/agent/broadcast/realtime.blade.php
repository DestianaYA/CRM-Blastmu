@extends('layouts.app')

@section('title', 'BLASTMU - Broadcast Realtime')
@section('page_title', 'BROADCAST REALTIME')

@section('styles')
    <link href="{{ asset('assets/datatables.min.css') }}" rel="stylesheet">
    <style>
        .card {
            border: none;
            border-radius: 12px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            border: none;
            font-weight: 600;
            border-radius: 8px;
            padding: 10px 20px;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #224abe 0%, #1a3b99 100%);
        }
        .badge-success {
            background-color: #1cc88a;
        }
        .badge-warning {
            background-color: #f6c23e;
            color: #fff;
        }
    </style>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-6 offset-md-3">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            <div class="card shadow mb-4">
                <div class="card-body">
                    <form action="{{ route('orders.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group">
                            <label for="message_id" class="font-weight-bold text-gray-800">Nama Pesan</label>
                            <select name="message_id" id="message_id" class="form-control" required>
                                <option value="">-- Pilih Pesan --</option>
                                @foreach($messages as $msg)
                                    <option value="{{ $msg->id }}">{{ $msg->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group" id="messagePreviewGroup" style="display: none;">
                            <label for="messagePreview" class="font-weight-bold text-gray-800">Isi Pesan (Preview)</label>
                            <textarea id="messagePreview" class="form-control" rows="3" disabled></textarea>
                        </div>

                        <div class="form-group">
                            <label for="format" class="font-weight-bold text-gray-800">Impor Kontak</label>
                            <select id="format" name="format" class="form-control" onchange="showOtherInput()">
                                <option value="csv">CSV</option>
                                <option value="txt">TXT</option>
                                <option value="xlsx">XLSX</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div id="otherFormatInput" class="form-group" style="display:none;">
                            <label for="otherFormat" class="font-weight-bold text-gray-800">Other Format (Nomor HP dipisahkan dengan koma)</label>
                            <textarea name="otherFormat" id="otherFormat" class="form-control" rows="3" placeholder="Contoh: 08123456789,08987654321"></textarea>
                        </div>

                        <div class="form-group" id="fileUploadGroup">
                            <label for="fileUpload" class="font-weight-bold text-gray-800">Upload File</label>
                            <input type="file" id="fileUpload" name="fileUpload" class="form-control-file" required>
                            <small class="form-text text-muted">Mendukung format file .csv, .txt, .xls, dan .xlsx</small>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block shadow-sm mt-4">Kirim Broadcast</button>
                    </form>
                </div>
            </div>
        </div>
@endsection

@section('scripts')
    <script>
        const messages = @json($messages);

        $(document).ready(function() {
            // Listener untuk preview pesan ketika memilih Nama Pesan
            $('#message_id').change(function() {
                var selectedId = $(this).val();
                var selectedMessage = messages.find(msg => msg.id == selectedId);
                var previewGroup = $('#messagePreviewGroup');
                var previewText = $('#messagePreview');
                
                if (selectedMessage && selectedMessage.message) {
                    previewText.val(selectedMessage.message);
                    previewGroup.slideDown();
                } else {
                    previewText.val('');
                    previewGroup.slideUp();
                }
            });
        });

        function showOtherInput() {
            var format = document.getElementById('format').value;
            var otherFormatInput = document.getElementById('otherFormatInput');
            var otherFormatText = document.getElementById('otherFormat');
            var fileUploadInput = document.getElementById('fileUpload');
            var fileUploadGroup = document.getElementById('fileUploadGroup');

            if (format === 'other') {
                otherFormatInput.style.display = 'block';
                otherFormatText.required = true;
                fileUploadGroup.style.display = 'none';
                fileUploadInput.required = false;
            } else {
                otherFormatInput.style.display = 'none';
                otherFormatText.required = false;
                fileUploadGroup.style.display = 'block';
                fileUploadInput.required = true;
            }
        }
    </script>
@endsection