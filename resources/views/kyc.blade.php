@extends('layouts.app1')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<div class="container d-flex justify-content-center my-5 align-items-center" style="min-height: 100vh;">
    <div class="card shadow-lg p-4" style="width: 100%; max-width: 600px;">
        <div class="card-body">
            <h2 class="text-center mb-4">Complete Your KYC</h2>
            <form action="{{ route('kyc.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
    <label for="fullName" class="form-label">Full Name</label>
    <input type="text" class="form-control" id="fullName" name="full_name" value="{{ auth()->user()->name ?? '' }}" required>
</div>

                <div class="mb-3">
                    <label for="dob" class="form-label">Date of Birth</label>
                    <input type="date" class="form-control" id="dob" name="dob" required>
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="idProof" class="form-label">Government Issued ID</label>
                    <input type="file" class="form-control" id="idProof" name="id_proof" required>
                </div>
                <div class="mb-3">
                    <label for="addressProof" class="form-label">Proof of Address</label>
                    <input type="file" class="form-control" id="addressProof" name="address_proof" required>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn w-100 shadow-sm" style="color:white; background:#ff4136; font-weight:600; border:none;">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>


@if (session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: '{{ session('error') }}',
        });
    </script>
@endif

@if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
        });
    </script>
@endif

@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
            title: 'Success!',
            text: "{{ session('success') }}",
            icon: 'success',
            confirmButtonText: 'OK',
            confirmButtonColor: '#ff4136',
        });
    });
</script>
@endif
@endsection
