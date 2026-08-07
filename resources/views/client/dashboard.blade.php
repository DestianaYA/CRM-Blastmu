@extends('layouts.app')

@section('title', 'BLASTMU - Dashboard')
@section('page_title', 'DASHBOARD')

@section('content')
    <!-- greetings -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div id="greeting-container" class="h5 mb-0 font-weight-bold text-gray-800">
                                <span id="greeting"></span>
                                <i id="weather-icon" class=""></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dropdown Card Example -->
    <div class="card">
    <div class="card-body">
        <h5 class="mb-3">Pengumuman</h5>
        @forelse($kontents as $item)
            <div class="p-3 mb-3" style="border-radius: 12px; border: 1px solid #e3e6f0;">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="badge badge-{{ $item->badgeColor() }}">{{ $item->badgeLabel() }}</span>
                    <small class="text-muted">{{ $item->created_at->diffForHumans() }}</small>
                </div>
                @if($item->notif)
                    <p class="mb-1">{{ nl2br(e($item->notif)) }}</p>
                @endif
                @if($item->sk)
                    <p class="text-muted mb-0" style="font-size: 0.85rem;">
                        <strong>S&K:</strong> {{ nl2br(e($item->sk)) }}
                    </p>
                @endif
            </div>
        @empty
            <p class="text-muted text-center py-4 mb-0">Belum ada pengumuman.</p>
        @endforelse
    </div>
</div>
@endsection

@section('scripts')
    <!-- greetings -->
    <script src="{{ asset('assets/js/greetings.js') }}"></script>
@endsection