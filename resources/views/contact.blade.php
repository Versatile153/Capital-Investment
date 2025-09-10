@extends("layouts.app3")

@section("content")
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
<meta name="csrf-token" content="{{ csrf_token() }}">

<style>
    .contact-page {
        background-color: #f8f9fa;
        color: #333;
        padding: 20px 0;
        overflow-x: hidden; /* Avoid horizontal scroll */
    }

    .contact-info i {
        color: #007bff;
    }

    .contact-info h5 {
        font-size: 1.25rem;
        margin-top: 0.5rem;
    }

    .contact-form {
        background-color: #fff;
        padding: 20px;
        border-radius: 8px;
    }

    .contact-form label {
        font-weight: bold;
    }

    .contact-form .form-control {
        border-radius: 5px;
    }

    .contact-form .btn {
        background-color: #007bff;
        color: #fff;
        font-weight: bold;
        transition: background-color 0.3s ease;
    }

    .contact-form .btn:hover {
        background-color: #0056b3;
    }

    .contact-info, .contact-form {
        animation: fadeInUp 1s ease;
    }

    input::placeholder, textarea::placeholder {
        color: #000060;
        font-style: italic;
        opacity: 1;
        font-size:14px;
        transition: color 0.3s ease, transform 0.3s ease;
    }

    /* Focus state of input field */
    input:focus, textarea:focus {
        border-color: #0066cc;
        background-color: #fff;
    }

    input:focus::placeholder, textarea:focus::placeholder {
        color: #0066cc;
        transform: translateY(-8px);
        font-size: 14px;
    }

    /* Keyframe Animations */
    @keyframes fadeInUp {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    /* Prevent Horizontal Scroll */
    body {
        overflow-x: hidden;
    }

    .modal-content {
        border-radius: 15px;
        border: none;
        box-shadow: 0 8px 24px rgba(0, 0, 96, 0.2);
    }

    .btn-close {
        filter: invert(1); /* Makes the close icon white */
    }

    .form-label {
        color: #000060;
        font-size: 14px;
    }

    .form-control {
        border: 1px solid #ddd;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .form-control:focus {
        border-color: #000060;
        box-shadow: 0 0 5px rgba(0, 0, 96, 0.4);
    }
</style>

<!-- Contact Page -->
<section class="contact-page py-5">
    <div class="container pt-5 mt-5">
        <!-- Heading Section -->
        <h1 class="text-center mt-5 pt-5 mb-4 fw-bold" style="color:#000060;">Get in Touch with Us</h1>
        <p class="text-center mb-5" style="color:#000060; font-size:14px;">We're here to answer any questions or inquiries you may have!</p>

        <!-- Contact Information Section -->
        <div class="row text-center mb-5 justify-content-center">
            <!-- Email -->
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="contact-info">
                    <i class="fas fa-envelope fa-2x mb-2"></i>
                    <h5 class="fw-bold">Email</h5>
                    <p>support@capitalcrest.com</p>
                </div>
            </div>

            <!-- Phone -->
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="contact-info">
                    <i class="fas fa-phone fa-2x mb-2"></i>
                    <h5 class="fw-bold">Phone</h5>
                    <p>+1 (352) 800-6400</p>
                </div>
            </div>

            <!-- Location -->
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="contact-info">
                    <i class="fas fa-map-marker-alt fa-2x mb-2"></i>
                    <h5 class="fw-bold">Location</h5>
                    <p>One Vanderbilt Avenue, New York, NY</p>
                </div>
            </div>

            <!-- WhatsApp -->
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="contact-info d-flex align-items-center justify-content-center">
                    <i class="fab fa-whatsapp fa-2x mr-3" style="background:white;"></i>
                    <div>
                        <h5 class="mb-1 fw-bold">WhatsApp</h5>
                        <p class="mb-0">
                            <a href="https://wa.me/17204140192" style="color:#000060; text-decoration:none;font-size:14px;">
                                Chat via WhatsApp
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show custom-alert" role="alert" id="successMessage">
        <div class="alert-content">
            <strong>Success!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show custom-alert" role="alert" id="errorMessage">
        <div class="alert-content">
            <strong>Error!</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
@endif

<!-- JavaScript to auto-dismiss the message after 1 minute -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-dismiss success message after 1 minute (60,000 ms)
        let successMessage = document.getElementById('successMessage');
        if (successMessage) {
            setTimeout(function() {
                successMessage.classList.remove('show');
                successMessage.classList.add('fade');
            }, 60000); // 60,000 ms = 1 minute
        }

        // Auto-dismiss error message after 1 minute (60,000 ms)
        let errorMessage = document.getElementById('errorMessage');
        if (errorMessage) {
            setTimeout(function() {
                errorMessage.classList.remove('show');
                errorMessage.classList.add('fade');
            }, 10000); // 60,000 ms = 1 minute
        }
    });
</script>

<!-- CSS for Custom Styling -->
<style>
    .custom-alert {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 1050;
        width: 80%;
        max-width: 500px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
        padding: 20px;
        background: linear-gradient(45deg, #ffbb33, #ff5e62);
        color: white;
        font-family: 'Arial', sans-serif;
        animation: slideIn 1s ease-out;
    }

    .alert-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .alert-content strong {
        font-size: 18px;
    }

    .alert .btn-close {
        color: white;
        background: transparent;
        border: none;
        font-size: 18px;
        cursor: pointer;
    }

    .alert-success {
        background: linear-gradient(45deg, #28a745, #218838);
    }

    .alert-danger {
        background: linear-gradient(45deg, #dc3545, #c82333);
    }

    /* Animation for sliding in */
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translate(-50%, -60%);
        }
        to {
            opacity: 1;
            transform: translate(-50%, -50%);
        }
    }
</style>

    <div class="container text-center">
        <!-- Button to Trigger Modal -->
        <button type="button" class="btn btn-primary btn-lg my-4"
                style="background: linear-gradient(45deg, #ff4136, #ff4137);
                       border: none;
                       padding: 15px 30px;
                       border-radius: 30px;
                       font-size: 18px;"
                data-bs-toggle="modal"
                data-bs-target="#contactModal">
            Get in Touch
        </button>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="contactModal" tabindex="-1" aria-labelledby="contactModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <!-- Modal Header -->
                <div class="modal-header justify-content-center" style="background-color: #000060; color: white;">
                    <h5 class="modal-title fw-bold" id="contactModalLabel">Contact Us</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="filter: invert(1);"></button>
                </div>
                <!-- Modal Body -->
                <div class="modal-body p-4">
   <div id="sessionMessage" class="alert d-none"></div>
   @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<form id="contactForm" method="POST" action="/contact-submit">
    @csrf  <!-- CSRF protection -->
    <div id="responseMessage"></div> <!-- Message container -->
    
    <div class="mb-4">
        <label for="name" class="form-label fw-bold">Name</label>
        <input type="text" class="form-control rounded-pill px-4 py-3" id="name" name="name" placeholder="Your Name" required>
    </div>
    <div class="mb-4">
        <label for="email" class="form-label fw-bold">Email</label>
        <input type="email" class="form-control rounded-pill px-4 py-3" id="email" name="email" placeholder="Your Email" required>
    </div>
    <div class="mb-4">
        <label for="phone" class="form-label fw-bold">Phone</label>
        <input type="tel" class="form-control rounded-pill px-4 py-3" id="phone" name="phone" placeholder="Your Phone Number">
    </div>
    <div class="mb-4">
        <label for="message" class="form-label fw-bold">Message</label>
        <textarea class="form-control rounded-3 px-4 py-3" id="message" name="message" rows="3" placeholder="Your Message" required></textarea>
    </div>
    <button type="submit" class="btn w-100 py-3 fw-bold" style="background: linear-gradient(45deg, #000060, #ff4136); color: white; border: none; border-radius: 30px; font-size: 16px;">
        Send Message
    </button>
    
</form>


</div>

            </div>
        </div>
    </div>

    <!-- Additional Information Section -->
    <div class="row text-center mt-5">
        <div class="col-md-12">
            <h5 style="color:#000060;">Visit Us at Our Office</h5>
            <p style="color:#000060;font-size:14px;">Feel free to drop by during business hours.</p>
        </div>
        <div class="col-md-12">
            <iframe src="https://www.google.com/maps/embed?..." width="100%" height="300" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
        </div>
    </div>
</section>

@endsection
