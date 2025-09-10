@extends('layouts.app1')

@section('content')
<style>
    body {
        font-family: 'Montserrat', sans-serif;
        background-color: #f4f6f9;
        margin: 0;
        padding: 0;
    }
    .fade-in {
        animation: fadeIn 1.5s ease-in-out;
    }
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .card-custom {
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .btn-primary {
        background-color: #007bff;
        border: none;
        font-weight: bold;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 12px rgba(0, 123, 255, 0.5);
    }
</style>

<div class="container mt-5 d-flex justify-content-center align-items-center" style="height: 70vh;">
    <div class="text-center fade-in">
        <h1 class="mb-4" style="font-size: 36px; font-weight: 700; color: #000060;">
            Transfer Your Wallet Balance
        </h1>
          <p class="mb-4" style="font-size: 14px; color: #000060; line-height: 1.6; max-width: 400px; margin: 0 auto;">
            Seamlessly transfer funds from your wallet to your deposit account in just a few clicks. Enjoy the convenience of managing your balances effortlessly.
        </p>

        <div class="card card-custom p-4 fade-in" style="max-width: 500px; margin: auto;">
             @if (session('success'))
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: '{{ session('success') }}',
                    confirmButtonColor: '#3085d6',
                });
            </script>
        @endif

        @if (session('error'))
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: '{{ session('error') }}',
                    confirmButtonColor: '#d33',
                });
            </script>
        @endif


            <form action="{{ route('wallet.transfer') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="amount" class="form-label">Amount to Transfer</label>
                    <input type="number" name="amount" id="amount" class="form-control" min="1" required>
                </div>
                <button type="submit" class="btn  w-100" style="color: white; font-weight: 600; background: #ff4136 !important;">Transfer</button>
            </form>
        </div>
    </div>
</div>
@endsection
