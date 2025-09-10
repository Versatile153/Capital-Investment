<!-- resources/views/activity_log/index.blade.php -->
@extends('layouts.app1')

@section('content')

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header text-white" style="color: white; font-weight: 600; background: #ff4136 !important;">
                    <h4 class="mb-0">Your Activity Log</h4>
                </div>
                <div class="card-body">

                    <!-- Search Form -->
                    <form method="GET" action="{{ route('activity-log.index') }}">
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <select name="activity_type" class="form-control">
                                    <option value="">Select Activity</option>
                                    <option value="login" {{ request('activity_type') == 'login' ? 'selected' : '' }}>Login</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <input type="date" name="start_date" class="form-control my-2" value="{{ request('start_date') }}">
                            </div>
                            <div class="col-md-4">
                                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-block" style="color: white; font-weight: 600; background: #ff4136 !important;">Search</button>
                            </div>
                        </div>
                    </form>

                    <!-- Logs Table -->
                    <div class="table-responsive mt-4">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Activity Type</th>
                                    <th>Description</th>
                                    <th>Date</th>
                                    <th>Device</th>
                                    <th>IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($logs as $log)
                                    <tr>
                                        <td>{{ ucfirst($log->activity_type) }}</td>
                                        <td>{{ $log->description }}</td>
                                        <td>{{ $log->created_at->format('d M, Y H:i') }}</td>
                                        <td>{{ $log->device ?? 'N/A' }}</td>
                                        <td>{{ $log->ip_address ?? 'N/A' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                   
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
