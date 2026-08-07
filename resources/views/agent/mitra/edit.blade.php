@extends('layouts.app')

@section('title', 'BLASTMU - Update Client')
@section('page_title', 'UPDATE CLIENT')

@section('content')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Client Profile</h6>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('agent.mitra.user.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-group text-center">
                    @if ($user->profile_image)
                        <img src="{{ asset('images/' . $user->profile_image) }}" alt="Profile Image" width="150" class="img-thumbnail">
                    @else
                        <img src="{{ asset('images/default-profile.png') }}" alt="Default Profile Image" width="150" class="img-thumbnail">
                    @endif
                    <div class="mt-3">
                        <input type="file" class="form-control-file" id="profile_image" name="profile_image" accept=".jpg,.jpeg,.png,.gif,.webp">
                    </div>
                </div>
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" name="name" value="{{ $user->name }}" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" value="{{ $user->email }}" class="form-control" disabled>
                </div>

                <div class="form-group">
                    <label for="phone_number">Phone Number:</label>
                    <input type="text" name="phone_number" value="{{ $user->phone_number }}" class="form-control">
                </div>

                <div class="form-group">
                    <label for="role">Role:</label>
                    <input type="text" value="{{ $user->role }}" class="form-control" disabled>
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori:</label>
                    <input type="text" value="{{ $user->kategori }}" class="form-control" disabled>
                </div>

                <div class="form-group">
                    <label for="address">Address:</label>
                    <input type="text" name="address" value="{{ $user->address }}" class="form-control">
                </div>

                <div class="form-group">
                    <label for="agent_id">Agent ID:</label>
                    <input type="text" value="{{ $user->agent_id }}" class="form-control" disabled>
                </div>

                <button type="submit" class="btn btn-primary">Update Profile</button>
            </form>
        </div>
    </div>
</div>
@endsection