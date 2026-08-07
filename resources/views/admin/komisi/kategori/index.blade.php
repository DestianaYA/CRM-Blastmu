@extends('layouts.app')

@section('title', 'BLASTMU - Kategori Komisi')
@section('page_title', 'KATEGORI KOMISI')

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-tags mr-2"></i>Daftar Kategori
            </h6>
            <a href="{{ route('admin.komisi.kategori.create') }}" class="btn btn-success btn-sm">
                <i class="fas fa-plus mr-1"></i>Tambah Kategori
            </a>
        </div>
        <div class="card-body">
            @if($kategoris->isEmpty())
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-inbox fa-3x mb-3"></i>
                    <p>Belum ada kategori. Silakan tambahkan kategori baru.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Kategori</th>
                                <th>Fee</th>
                                <th>Jumlah Anggota</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kategoris as $index => $kategori)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $kategori->name }}</td>
                                    <td>{{ $kategori->fee }}</td>
                                    <td>{{ $kategori->jumlah_anggota }}</td>
                                    <td>
                                        <a href="{{ route('admin.komisi.kategori.edit', ['id' => $kategori->id]) }}"
                                           class="btn btn-info btn-sm">
                                            <i class="fas fa-edit mr-1"></i>Edit
                                        </a>
                                        <form action="{{ route('admin.komisi.kategori.destroy', ['id' => $kategori->id]) }}"
                                              method="POST" style="display:inline;"
                                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash mr-1"></i>Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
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