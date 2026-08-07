@extends('layouts.app')

@section('title', 'Create User - Admin')

@section('content')
<div class="card shadow mb-4" style="max-width: 600px; margin: 0 auto;">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Create New User</h6>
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
        <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group mb-3">
                <label for="name" class="font-weight-bold text-gray-700 small">Name:</label>
                <input type="text" class="form-control" id="name" name="name" style="border-radius: 8px;" required>
            </div>
            <div class="form-group mb-3">
                <label for="phone" class="font-weight-bold text-gray-700 small">Phone Number:</label>
                <input type="text" class="form-control" id="phone" name="phone_number" style="border-radius: 8px;" required>
            </div>
            <div class="form-group mb-3">
                <label for="email" class="font-weight-bold text-gray-700 small">Email:</label>
                <input type="email" class="form-control" id="email" name="email" style="border-radius: 8px;" required>
            </div>
            <div class="form-group mb-3">
                <label for="password" class="font-weight-bold text-gray-700 small">Password:</label>
                <div class="input-group">
                    <input type="password" class="form-control" id="password" name="password" style="border-radius: 8px 0 0 8px;" required>
                    <div class="input-group-append">
                        <span class="input-group-text" onclick="togglePassword('password')" style="border-radius: 0 8px 8px 0; cursor: pointer;">
                            <i class="fa fa-eye" id="togglePasswordIcon1"></i>
                        </span>
                    </div>
                </div>
            </div>
            <div class="form-group mb-3">
                <label for="password_confirmation" class="font-weight-bold text-gray-700 small">Confirm Password:</label>
                <div class="input-group">
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" style="border-radius: 8px 0 0 8px;" required>
                    <div class="input-group-append">
                        <span class="input-group-text" onclick="togglePassword('password_confirmation')" style="border-radius: 0 8px 8px 0; cursor: pointer;">
                            <i class="fa fa-eye" id="togglePasswordIcon2"></i>
                        </span>
                    </div>
                </div>
            </div>
            <div class="form-group mb-3">
                <label for="profile_image" class="font-weight-bold text-gray-700 small">Profile Photo:</label>
                <input type="file" class="form-control-file" id="profile_image" name="profile_image">
            </div>
            <div class="form-group mb-3">
                <label for="role" class="font-weight-bold text-gray-700 small">Role:</label>
                <select class="form-control" id="role" name="role" style="border-radius: 8px;" required>
                    <option value="superadmin">Superadmin</option>
                    <option value="admin">Admin</option>
                    <option value="agent">Agent</option>
                </select>
            </div>
            <div class="form-group mb-4">
                <label for="address" class="font-weight-bold text-gray-700 small">Address:</label>
                <textarea class="form-control" id="address" name="address" rows="3" style="border-radius: 8px;" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-block font-weight-bold py-2.5 shadow-sm" style="border-radius: 12px; background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); border: none;">
                <i class="fas fa-save mr-1"></i> Submit User
            </button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function togglePassword(fieldId) {
        var field = document.getElementById(fieldId);
        var iconId = fieldId === 'password' ? 'togglePasswordIcon1' : 'togglePasswordIcon2';
        var icon = document.getElementById(iconId);
        if (field.type === "password") {
            field.type = "text";
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            field.type = "password";
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endsection