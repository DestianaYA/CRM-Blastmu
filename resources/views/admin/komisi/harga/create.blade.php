@extends('layouts.app')

@section('title', 'BLASTMU - Harga Pesan')
@section('page_title', 'HARGA PESAN')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-money-bill-wave mr-2"></i>Update Harga Pesan
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('komisi.harga.update') }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="form-group">
                            <label for="harga"><strong>Harga per Pesan (Rp)</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Rp</span>
                                </div>
                                <input type="number" class="form-control @error('harga') is-invalid @enderror"
                                       id="harga" name="harga"
                                       value="{{ old('harga', $harga->harga ?? '') }}"
                                       min="0" placeholder="Masukkan harga per pesan" required>
                                @error('harga')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="form-text text-muted">Harga yang dikenakan kepada pengguna per pesan yang dikirim.</small>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-1"></i>Update Harga
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
@endsection

@section('scripts')
    <script>
        setTimeout(function() {
            var alert = document.querySelector('.alert');
            if (alert) { $(alert).alert('close'); }
        }, 4000);
    </script>
@endsection