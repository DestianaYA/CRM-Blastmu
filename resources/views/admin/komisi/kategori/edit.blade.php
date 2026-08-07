@extends('layouts.app')

@section('title', 'BLASTMU - Edit Kategori')
@section('page_title', 'EDIT KATEGORI')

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
                        <i class="fas fa-edit mr-2"></i>Edit Kategori
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.komisi.kategori.update', ['kategori' => $kategori->id]) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="name"><strong>Nama Kategori</strong></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name', $kategori->name) }}"
                                   placeholder="Masukkan nama kategori" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="fee"><strong>Fee</strong></label>
                            <input type="number" class="form-control @error('fee') is-invalid @enderror"
                                   id="fee" name="fee" value="{{ old('fee', $kategori->fee) }}"
                                   step="0.01" min="0" required>
                            @error('fee')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="jumlah_anggota"><strong>Jumlah Anggota</strong></label>
                            <input type="number" class="form-control @error('jumlah_anggota') is-invalid @enderror"
                                   id="jumlah_anggota" name="jumlah_anggota"
                                   value="{{ old('jumlah_anggota', $kategori->jumlah_anggota) }}"
                                   min="0" required>
                            @error('jumlah_anggota')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.komisi.kategori.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left mr-1"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-1"></i>Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
@endsection