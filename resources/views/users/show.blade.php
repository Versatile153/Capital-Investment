@extends('layouts.app2')

@section('content')
<div class="container mt-5">
    <style>
        .text-custom {
            color: #000066;
            font-size: 14px;
        }
    </style>

    <div class="text-center mb-4">
        <h1 class="display-4 text-primary animate__animated animate__fadeInDown text-custom">{{ $user->name }}'s Details</h1>
        <p class="text-muted text-custom">Comprehensive details about the user.</p>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- User Profile Section -->
    @if($user->profile)
    <div class="card mb-4 shadow-sm animate__animated animate__zoomIn">
        <div class="card-body text-custom">
            <h5 class="card-title text-dark">Profile</h5>
            <div class="row">
                <div class="col-md-6 col-12">
                    <p><strong>Full Name:</strong> {{ $user->profile->full_name }}</p>
                    <p><strong>Email:</strong> {{ $user->profile->email }}</p>
                </div>
                <div class="col-md-6 col-12">
                    <p><strong>Phone:</strong> {{ $user->profile->phone }}</p>
                    <p><strong>Address:</strong> {{ $user->profile->address }}</p>
                </div>
                <div class="col-md-6 col-12">
                    <p><strong>Bank:</strong> {{ $user->profile->account_name }}</p>
                    <p><strong>Account:</strong> {{ $user->profile->account_number }}</p>
                </div>
            </div>
            <p><strong>Date of Birth:</strong> {{ $user->profile->dob ? \Carbon\Carbon::parse($user->profile->dob)->format('F d, Y') : 'N/A' }}</p>
            <p><strong>Gender:</strong> {{ $user->profile->gender }}</p>
            <div class="d-flex flex-column flex-md-row">
                @if($user->is_active)
                    <form action="{{ route('users.deactivate', $user->id) }}" method="POST" class="me-md-2 w-100">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger w-100">Deactivate</button>
                    </form>
                @else
                    <form action="{{ route('users.activate', $user->id) }}" method="POST" class="w-100">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success w-100">Activate</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
    @endif

    <!-- Deposits Section -->
    <div class="card mb-4 shadow-sm animate__animated animate__fadeInLeft">
        <div class="card-body text-custom">
            <h5 class="card-title text-dark">Deposits</h5>
            @if($user->deposits->isEmpty())
                <p class="text-muted">No deposits available.</p>
            @else
                <ul class="list-group">
                    @foreach ($user->deposits as $deposit)
                        <li class="list-group-item d-flex flex-column flex-md-row justify-content-between align-items-start text-custom">
                            <div>
                                <span>{{ $deposit->amount }} - {{ \Carbon\Carbon::parse($deposit->created_at)->format('F d, Y') }}</span>
                                <br>
                                <span>{{ ucfirst($deposit->payment_method) }}</span>
                                @if ($deposit->receipt)
                                    <div class="mt-2">
                                        <img src="{{ asset($deposit->receipt) }}" alt="Receipt" class="img-thumbnail img-fluid" style="max-width: 150px;">
                                    </div>
                                @endif
                            </div>
                            <div class="d-flex flex-column flex-md-row align-items-center mt-2 mt-md-0">
                                @if ($deposit->payment_method !== 'game_stake')
                                    <a href="{{ route('admin.deposits.approve', $deposit->id) }}" class="text-success me-2" title="Approve">
                                        <i class="fas fa-check-circle"></i>
                                    </a>
                                    <a href="{{ route('admin.deposits.unapprove', $deposit->id) }}" class="text-warning" title="Unapprove">
                                        <i class="fas fa-times-circle"></i>
                                    </a>
                                @endif
                                <button class="btn btn-warning btn-sm mt-2 mt-md-0" data-bs-toggle="collapse" data-bs-target="#add-money-form-{{ $deposit->id }}">Add Money</button>
                            </div>
                        </li>
                        <li class="list-group-item collapse" id="add-money-form-{{ $deposit->id }}">
                            <form action="{{ route('admin.users.addMoney', $user->id) }}" method="POST">
                                @csrf
                                <div class="d-flex flex-column flex-md-row align-items-center">
                                    <input type="number" name="amount" class="form-control me-2" placeholder="Enter Amount" required>
                                    <button class="btn btn-primary btn-sm mt-2 mt-md-0">Submit</button>
                                </div>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <!-- Make Tables Responsive -->
    <div class="card mb-4 shadow-sm animate__animated animate__fadeInUp">
        <div class="card-body text-custom">
            <h5 class="card-title text-dark">Payments</h5>
            @if($user->payments->isEmpty())
                <p class="text-muted">No payments recorded.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover text-custom">
                        <thead>
                            <tr>
                                <th>Amount</th>
                                <th>Currency</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Transaction ID</th>
                                <th>Name</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($user->payments as $payment)
                                <tr>
                                    <td>{{ $payment->amount }}</td>
                                    <td>{{ $payment->currency }}</td>
                                    <td>{{ \Carbon\Carbon::parse($payment->created_at)->format('F d, Y') }}</td>
                                    <td>{{ ucfirst($payment->status) }}</td>
                                    <td>{{ $payment->transaction_id }}</td>
                                    <td>{{ $payment->name }}</td>
                                    <td>{{ $payment->email }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
<div class="text-center my-4">
    <a href="#email-form-{{ $user->id }}" class="btn btn-primary btn-lg animate__animated animate__pulse animate__infinite" data-bs-toggle="collapse" role="button">
        Send Email
    </a>
</div>

<!-- Email Form (Dropdown) -->
<div class="collapse" id="email-form-{{ $user->id }}">
    <div class="d-flex justify-content-center">
        <div class="card shadow-sm mb-4" style="width: 100%; max-width: 600px;">
            <div class="card-body text-custom">
                <form action="{{ route('getusers.sendMail', $user->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email-subject" class="form-label">Subject</label>
                        <input type="text" name="subject" id="email-subject" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="email-body" class="form-label">Body</label>
                        <textarea name="body" id="email-body" rows="5" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Send Email</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
