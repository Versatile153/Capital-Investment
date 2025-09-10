@extends("layouts.app3")

@section("content")

    <style>
        /* Custom Styles */
        body {
            background-color: #f8f9fa;
            color: #333;
            font-size: 16px;
        }

        .hero-section {
            background-image: url('https://i.imgur.com/yCWFwUK.jpeg'); /* Replace with relevant background */
            background-size: cover;
            background-position: center;
            position: relative;
            padding: 60px 0;
            color: #fff;
        }

        .hero-overlay {
            background-color: rgba(0, 0, 0, 0.6);
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .promo-title {
            font-size: 2.5rem;
            font-weight: bold;
        }

        .referral-box {
            background-color: #fff;
            border: 1px solid #ddd;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .cta-btn {
            background-color: #0C6B81;
            color: #fff;
            padding: 12px 24px;
            border-radius: 30px;
            transition: background-color 0.3s ease;
            font-size: 16px;
        }

        .cta-btn:hover {
            background-color: #095667;
            text-decoration: none;
        }

        .social-buttons a {
            margin: 0 8px;
            font-size: 24px;
            color: #fff;
            border-radius: 50%;
            display: inline-block;
            width: 50px;
            height: 50px;
            line-height: 50px;
            text-align: center;
            transition: 0.3s;
        }

        .social-buttons a.facebook { background: #3b5998; }
        .social-buttons a.whatsapp { background: #25d366; }
        .social-buttons a.twitter { background: #1da1f2; }

        .social-buttons a:hover {
            opacity: 0.8;
        }
    </style>

<!-- Hero Section -->
<section class="hero-section text-center">
    <div class="hero-overlay"></div>
    <div class="container hero-content mt-5 pt-5">
        <h1 class="promo-title mt-4">Share Your Referral Link</h1>
        <p class="lead" style="font-size:16px;">Invite friends and earn rewards! Share your link below.</p>
    </div>
</section>

<!-- Referral Link Section -->
<section class="py-5 bg-light">
    <div class="container text-center">
        <div class="referral-box shadow-lg p-5 rounded bg-white position-relative">
            <h3 class="fw-bold mb-4" style="color:#000060;">Your Referral Link</h3>
            <p class="text-secondary mb-4" style="font-size:16px;color:#000060;">Share this link with friends to start earning rewards.</p>

            <!-- Display the Referral Link -->
            <div id="referralLinkContainer" class="mb-3">
                <input type="text" id="referralLink" style="font-size:16px;color:#000060;"
                       class="form-control text-center shadow-sm animate__animated animate__fadeIn" 
                       value="{{ route('register', ['ref' => $user->referral_code]) }}" readonly>
            </div>

            <!-- Copy Link Button -->
            <button id="copyLinkBtn" 
                    class="btn shadow-sm animate__animated animate__zoomIn" 
                    onclick="copyReferralLink()" style="color:white; background:#ff4136;font-weight:600;font-size:16px;">
                Copy Link
            </button>

            <!-- Divider -->
            <hr class="my-4">

            <!-- Social Media Share Buttons -->
            <div class="d-flex justify-content-center gap-3">
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('register', ['ref' => $user->referral_code])) }}" 
                   target="_blank" 
                   class="btn btn-outline-primary shadow rounded-circle d-flex align-items-center justify-content-center social-button facebook animate__animated animate__bounceIn"
                   title="Share on Facebook">
                    <i class="bi bi-facebook fs-4" style="color:#ff4136;"></i>
                </a>
                <a href="https://api.whatsapp.com/send?text=Join%20Sure555%20and%20earn%20rewards!%20{{ urlencode(route('register', ['ref' => $user->referral_code])) }}" 
                   target="_blank" 
                   class="btn btn-outline-success shadow rounded-circle d-flex align-items-center justify-content-center social-button whatsapp animate__animated animate__bounceIn"
                   title="Share on WhatsApp">
                    <i class="bi bi-whatsapp fs-4"></i>
                </a>
                <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('register', ['ref' => $user->referral_code])) }}&text=Join%20Sure555%20and%20earn%20rewards!" 
                   target="_blank" 
                   class="btn btn-outline-info shadow rounded-circle d-flex align-items-center justify-content-center social-button twitter animate__animated animate__bounceIn"
                   title="Share on Twitter">
                    <i class="bi bi-twitter fs-4" style="color:#000060"></i>
                </a>
            </div>

            <!-- Decorative Animations -->
            <div class="position-absolute top-0 start-50 translate-middle">
                <i class="bi bi-gift-fill text-primary display-1 opacity-25 animate__animated animate__pulse animate__infinite"></i>
            </div>
            <div class="position-absolute bottom-0 start-50 translate-middle-x">
                <i class="bi bi-star-fill text-warning display-4 opacity-25 animate__animated animate__fadeInUp animate__infinite"></i>
            </div>
        </div>
    </div>
</section>

<!-- JavaScript for Copy Functionality using SweetAlert -->
<script>
// Function to copy referral link to clipboard
function copyReferralLink() {
    const referralLinkInput = document.getElementById('referralLink');
    referralLinkInput.select();
    referralLinkInput.setSelectionRange(0, 99999); // For mobile devices
    navigator.clipboard.writeText(referralLinkInput.value)
        .then(() => {
            // Show SweetAlert success message
            Swal.fire({
                icon: 'success',
                title: 'Link copied!',
                text: 'You can now share your referral link with friends.',
                confirmButtonText: 'Okay',
                background: '#ff4136',
                color: '#fff'
            });
        })
        .catch(err => {
            console.error('Failed to copy link:', err);
            // Show SweetAlert error message in case of failure
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Failed to copy the link. Please try again.',
                confirmButtonText: 'Okay',
                background: '#ff4136',
                color: '#fff'
            });
        });
}
</script>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Bootstrap Icons CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

@endsection
