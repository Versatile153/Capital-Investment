@extends('layouts.app2')

@section('content')

<div class="container py-5">
    <h2 class="text-center mb-4 text-primary">KYC Management</h2>
    
    <div class="card shadow-lg p-4">
        <div class="card-body">
            <table class="table table-striped table-hover table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kycs as $kyc)
                    <tr>
                        <td>{{ $kyc->full_name }}</td>
                        <td>
                            <span class="badge badge-{{ $kyc->status == 'Approved' ? 'success' : ($kyc->status == 'Rejected' ? 'danger' : 'warning') }}">
                                {{ $kyc->status }}
                            </span>
                        </td>
                        <td>
                            <form action="{{ route('kyc.update', $kyc->id) }}" method="POST" id="kyc-form-{{ $kyc->id }}">
                                @csrf
                                @method('PUT')
                                <div class="dropdown">
                                    <select name="status" id="status-{{ $kyc->id }}" class="custom-select" onchange="confirmStatusChange({{ $kyc->id }})">
                                        <option value="Pending" {{ $kyc->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="Approved" {{ $kyc->status == 'Approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="Rejected" {{ $kyc->status == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                    </select>
                                </div>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmStatusChange(kycId) {
        const form = document.getElementById('kyc-form-' + kycId);
        const status = document.getElementById('status-' + kycId).value;

        Swal.fire({
            title: 'Are you sure?',
            text: "You are about to update the KYC status to " + status + ".",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, update it!',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Submit the form if user confirms
                form.submit();
            }
        });
    }
</script>

@endsection
