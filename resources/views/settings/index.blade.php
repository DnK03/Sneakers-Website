@extends('layouts.app')

@section('title', 'Settings')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold">Settings</h2>
    <p class="text-muted">Manage your account settings and preferences.</p>

    <div class="card mt-4">
        <div class="card-body">
            <h5>Account</h5>
            <p class="mb-1"><strong>Name:</strong> {{ Auth::user()->name }}</p>
            <p class="mb-3"><strong>Email:</strong> {{ Auth::user()->email }}</p>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-dark">Back to Dashboard</a>
        </div>
    </div>

    <div class="row g-4 mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5>Change Password</h5>

                    @if($errors->has('current_password'))
                        <div class="alert alert-danger">{{ $errors->first('current_password') }}</div>
                    @endif

                    <form method="POST" action="{{ route('settings.password') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Current password</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm new password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                        <button class="btn btn-dark">Update Password</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5>Change Email</h5>

                    @if($errors->has('email'))
                        <div class="alert alert-danger">{{ $errors->first('email') }}</div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form method="POST" action="{{ route('settings.email') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">New email</label>
                            <input type="email" name="new_email" class="form-control" required>
                        </div>
                        <button class="btn btn-outline-dark">Send Confirmation</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
