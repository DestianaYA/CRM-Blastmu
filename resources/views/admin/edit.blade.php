@extends('layouts.app')

@section('title', 'Edit User - Admin')

@section('content')
<div class="card shadow mb-4" style="max-width: 600px; margin: 0 auto;">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Edit User Profile</h6>
    </div>
    <div class="card-body p-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 8px;">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" style="border-radius: 8px;">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('user.update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group text-center mb-4">
                <div class="position-relative d-inline-block">
                    @if ($user->profile_image)
                        <img src="{{ asset('images/' . $user->profile_image) }}" alt="Profile Image" width="120" height="120" class="img-thumbnail rounded-circle shadow-sm" style="object-fit: cover; width: 120px; height: 120px;">
                    @else
                        <img src="{{ asset('images/default-profile.png') }}" alt="Default Profile Image" width="120" height="120" class="img-thumbnail rounded-circle shadow-sm" style="object-fit: cover; width: 120px; height: 120px;">
                    @endif
                </div>
                <div class="mt-3">
                    <label for="profile_image" class="font-weight-bold text-primary small style-upload-btn" style="cursor: pointer;">
                        <i class="fas fa-camera mr-1"></i> Ganti Foto Profil
                    </label>
                    <input type="file" name="profile_image" id="profile_image" class="form-control-file d-none" onchange="previewFile()">
                    <span id="file-name-text" class="d-block text-muted small mt-1"></span>
                </div>
            </div>

            <div class="form-group mb-3">
                <label for="name" class="font-weight-bold text-gray-700 small">Name:</label>
                <input type="text" name="name" id="name" value="{{ $user->name }}" class="form-control" style="border-radius: 8px;" required>
            </div>

            <div class="form-group mb-3">
                <label for="email" class="font-weight-bold text-gray-700 small">Email:</label>
                <input type="email" id="email" value="{{ $user->email }}" class="form-control bg-light" style="border-radius: 8px;" disabled>
            </div>

            <div class="form-group mb-3">
                <label for="phone_number" class="font-weight-bold text-gray-700 small">Phone Number:</label>
                <input type="text" name="phone_number" id="phone_number" value="{{ $user->phone_number }}" class="form-control" style="border-radius: 8px;">
            </div>

            <div class="form-group mb-3">
                <label for="role" class="font-weight-bold text-gray-700 small">Role:</label>
                <input type="text" id="role" value="{{ $user->role }}" class="form-control bg-light" style="border-radius: 8px;" disabled>
            </div>

            <div class="form-group mb-3">
                <label for="kategori" class="font-weight-bold text-gray-700 small">Kategori:</label>
                <input type="text" id="kategori" value="{{ $user->kategori }}" class="form-control bg-light" style="border-radius: 8px;" disabled>
            </div>

            <div class="form-group mb-3">
                <label for="address" class="font-weight-bold text-gray-700 small">Address:</label>
                <input type="text" name="address" id="address" value="{{ $user->address }}" class="form-control" style="border-radius: 8px;">
            </div>

            <div class="form-group mb-4">
                <label for="agent_id" class="font-weight-bold text-gray-700 small">Agent ID:</label>
                <input type="text" id="agent_id" value="{{ $user->agent_id }}" class="form-control bg-light" style="border-radius: 8px;" disabled>
            </div>

            <button type="submit" class="btn btn-primary btn-block font-weight-bold py-2.5 shadow-sm" style="border-radius: 12px; background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); border: none;">
                <i class="fas fa-save mr-1"></i> Update Profile
            </button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function previewFile() {
        const fileInput = document.getElementById('profile_image');
        const textSpan = document.getElementById('file-name-text');
        if(fileInput.files.length > 0) {
            textSpan.textContent = "Terpilih: " + fileInput.files[0].name;
        }
    }
</script>
@endsection

@section('styles')
<style>
    .style-upload-btn {
        background: rgba(78, 115, 223, 0.08);
        padding: 6px 16px;
        border-radius: 20px;
        transition: all 0.2s ease;
    }
    .style-upload-btn:hover {
        background: #4e73df;
        color: white !important;
    }
</style>
@endsection