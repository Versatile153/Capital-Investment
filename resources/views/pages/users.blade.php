@extends('layouts.app2')

@section('content')
<div class="container py-5">
    <!-- Welcome Section -->
    <div class="row justify-content-center mb-5">
        <div class="col-md-8 text-center">
            <div class="p-4 shadow rounded-4 bg-light">
                <h2 class="fw-bold text-primary mb-3">Welcome to Users Page!</h2>
                <p class="mb-0" style="font-size: 14px; color: #0056b3;">Manage users, activate, and deactivate accounts seamlessly.</p>
            </div>
        </div>
    </div>

    <!-- Search Form -->
    <div class="row justify-content-center mb-4">
        <div class="col-md-6">
            <form method="GET" action="{{ route('users.index') }}">
                <div class="input-group shadow-sm">
                    <input type="text" name="search" class="form-control" placeholder="Search by email..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            {!! session('error') !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Users Grid -->
    <div class="row g-4">
        @foreach($users as $user)
            <div class="col-md-6 col-lg-4">
                <div class="card shadow rounded-4">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold text-dark">{{ $user->name }}</h5>
                        <p class="card-text text-muted" style="font-size: 14px;">Email: {{ $user->email }}</p>
                        <p class="card-text">
                            @if($user->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </p>

                        <div class="d-flex justify-content-center">
                            @if($user->is_active)
                                <form action="{{ route('users.deactivate', $user->id) }}" method="POST" class="me-2">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Deactivate</button>
                                </form>
                            @else
                                <form action="{{ route('users.activate', $user->id) }}" method="POST" class="me-2">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success">Activate</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

@section('scripts')
    <script>
        // Automatically hide the alert after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    </script>
@endsection
@endsection
