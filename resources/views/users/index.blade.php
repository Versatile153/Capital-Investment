@extends('layouts.app2')

@section('content')

<div class="container mt-5">
    <div class="text-center mb-5">
        <h1 class="display-4 text-primary fw-bold animate__animated animate__fadeInDown">Our Users</h1>
        <p class="text-muted animate__animated animate__fadeInUp">Explore our community members and learn more about them!</p>
    </div>

    <!-- Filter Form -->
    <div class="mb-4">
        <form method="GET" action="{{ route('users.index') }}">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <input type="text" name="email" class="form-control" placeholder="Search by Email" value="{{ request('email') }}">
                </div>
                <div class="col-md-4 mb-3">
                    <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                </div>
                <div class="col-md-4 mb-3">
                    <button type="submit" class="btn btn-primary btn-block">Search</button>
                </div>
            </div>
        </form>
    </div>



    <!-- Users List -->
    <div class="row justify-content-center">
        @foreach ($users as $user)
        <div class="col-md-4 mb-4">
            <div class="card shadow-lg border-0 animate__animated animate__zoomIn">
                <div class="card-body text-center">
                    <div class="user-avatar mb-3">
                        <img src="https://via.placeholder.com/100" alt="{{ $user->name }}" class="rounded-circle border border-3 border-primary">
                    </div>
                    <h5 class="card-title text-dark fw-bold">{{ $user->name }}</h5>
                   
                     <div class="d-flex align-items-center">
    <a href="{{ route('users.show', $user->id) }}" class="btn btn-primary btn-sm me-2">
        View user
    </a>

    @if($user->is_active)
        <form action="{{ route('users.deactivate', $user->id) }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn btn-sm btn-danger">Deactivate</button>
        </form>
    @else
        <form action="{{ route('users.activate', $user->id) }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn btn-sm btn-success">Activate</button>
        </form>
    @endif
</div>

                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Add additional animation libraries -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<!-- Add some custom CSS -->
<style>
    .user-avatar img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .user-avatar img:hover {
        transform: scale(1.1);
    }

    .card {
        transition: box-shadow 0.3s ease;
    }

    .card:hover {
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }
</style>
@endsection
