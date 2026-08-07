@extends('layouts.app')

@section('title', 'BLASTMU - Broadcast Terjadwal')
@section('page_title', 'BROADCAST TERJADWAL')

@section('content')
    <div class="row">
        <div class="col-md-6 offset-md-3">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <div class="card shadow mb-4">
                <div class="card-body">
                    <form action="{{ route('orders.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="message_id" class="font-weight-bold text-gray-800">Nama Pesan</label>
                            <select id="message_id" name="message_id" class="form-control" required>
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
                            <label for="format">Impor Kontak:</label>
                            <select id="format" name="format" class="form-control" onchange="showOtherInput()">
                                <option value="csv">CSV</option>
                                <option value="xlsx">XLSX</option>
                                <option value="txt">TXT</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div id="otherFormatInput" class="form-group" style="display:none;">
                            <label for="otherFormat">Other Format:</label>
                            <textarea name="otherFormat" id="otherFormat" class="form-control" rows="4"></textarea>
                        </div>

                        <div class="form-group" id="fileUploadGroup">
                            <label for="fileUpload">Upload File:</label>
                            <input type="file" id="fileUpload" name="fileUpload" class="form-control-file" required>
                            <small class="form-text text-muted">Mendukung format file .csv, .txt, dan .xlsx</small>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="time">Jam:</label>
                                <input type="time" id="time" name="time" class="form-control" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="date">Tanggal:</label>
                                <input type="date" id="date" name="date" class="form-control" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        const messages = @json($messages);

        document.getElementById('message_id').addEventListener('change', function () {
            const selectedId = this.value;
            const selectedMessage = messages.find(msg => msg.id == selectedId);
            const previewGroup = document.getElementById('messagePreviewGroup');
            const previewText = document.getElementById('messagePreview');
            
            if (selectedMessage) {
                previewText.value = selectedMessage.message;
                previewGroup.style.display = 'block';
            } else {
                previewText.value = '';
                previewGroup.style.display = 'none';
            }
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