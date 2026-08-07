@extends('layouts.app')

@section('title', 'BLASTMU - Kontent')
@section('page_title', 'KONTENT')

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
                        <i class="fas fa-bell mr-2"></i>Kirim Kontent ke Dashboard
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('kontent.store') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="notif"><strong>Notifikasi</strong></label>
                            <textarea name="notif" id="notif" class="form-control @error('notif') is-invalid @enderror" rows="4"
                                placeholder="Tulis notifikasi untuk ditampilkan di dashboard...">{{ old('notif') }}</textarea>
                            @error('notif')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="sk"><strong>Syarat &amp; Ketentuan (S&amp;K)</strong></label>
                            <textarea name="sk" id="sk" class="form-control @error('sk') is-invalid @enderror" rows="3"
                                placeholder="Opsional, isi kalau relevan...">{{ old('sk') }}</textarea>
                            @error('sk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="type"><strong>Kategori</strong></label>
                                <select id="type" name="type" class="form-control @error('type') is-invalid @enderror" required>
                                    <option value="info" {{ old('type') == 'info' ? 'selected' : '' }}>Info Umum</option>
                                    <option value="price_change" {{ old('type') == 'price_change' ? 'selected' : '' }}>Perubahan Harga</option>
                                    <option value="new_feature" {{ old('type') == 'new_feature' ? 'selected' : '' }}>Fitur Baru</option>
                                    <option value="maintenance" {{ old('type') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="role"><strong>Tujuan Role</strong></label>
                                <select id="role" name="role" class="form-control @error('role') is-invalid @enderror" required>
                                    <option value="">-- Pilih Role --</option>
                                    <option value="agent" {{ old('role') == 'agent' ? 'selected' : '' }}>Agent</option>
                                    <option value="client" {{ old('role') == 'client' ? 'selected' : '' }}>Client</option>
                                </select>
                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane mr-2"></i>Kirim Kontent
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-history mr-2"></i>Riwayat Kontent
                    </h6>
                </div>
                <div class="card-body">
                    @forelse($kontents as $item)
                        <div class="p-3 mb-3" style="border-radius: 12px; border: 1px solid #e3e6f0;">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <span class="badge badge-{{ $item->badgeColor() }}">{{ $item->badgeLabel() }}</span>
                                    <span class="badge badge-secondary">{{ ucfirst($item->role) }}</span>
                                </div>
                                <small class="text-muted">{{ $item->created_at->diffForHumans() }}</small>
                            </div>
                            @if($item->notif)
                                <p class="mb-1" style="font-size: 0.9rem;"><strong>Notif:</strong> {{ $item->notif }}</p>
                            @endif
                            @if($item->sk)
                                <p class="text-muted mb-2" style="font-size: 0.85rem;"><strong>S&K:</strong> {{ $item->sk }}</p>
                            @endif

                            <div class="d-flex justify-content-end">
                                <form action="{{ route('kontent.destroy', $item->id) }}" method="POST"
                                      onsubmit="return confirm('Hapus kontent ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center py-4 mb-0">Belum ada kontent.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
@endsection

@section('scripts')
    <script>
        setTimeout(function() {
            var alert = document.querySelector('.alert');
            if (alert) {
                $(alert).alert('close');
            }
        }, 4000);
    </script>
@endsection