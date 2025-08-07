@extends('layouts.app')

@section('content')

<div class="page-content">
    <!-- inner page banner -->
    <div class="dz-bnr-inr overlay-secondary-dark dz-bnr-inr-sm"
        style="background-image:url(images/background/bg3.jpg);">
        <div class="container">
            <div class="dz-bnr-inr-entry">
                <h1>Login</h1>
                <nav aria-label="breadcrumb" class="breadcrumb-row">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html"> Home</a></li>
                        <li class="breadcrumb-item">Login</li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    <!-- inner page banner End-->

    <!-- contact area -->
    <section class="content-inner shop-account">
        <!-- Product -->
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 mb-4">
                    <div class="login-area">
                        <div class="tab-content">
                            <h4>NEW CUSTOMER</h4>
                            <p>By creating an account with our store, you will be able to move through the checkout
                                process faster, store multiple shipping addresses, view and track your orders in your
                                account and more.</p>
                            <a class="btn btn-primary btnhover m-r5 button-lg radius-no"
                                href="shop-registration.html">CREATE AN ACCOUNT</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 mb-4">
                    <div class="login-area">
                        <div class="tab-content nav">
                            <form id="login" method="POST"
                                action="{{ route('verify.otp.submit', ['email' => $email]) }}"
                                class="tab-pane active col-12">
                                @csrf
                                <h4 class="text-secondary">Verify email account</h4>
                                <p class="font-weight-600">A 6 digit code has been sent to your email. Enter here to
                                    verify</p>

                                <div class="mb-4">
                                    <label for="label-title">Code *</label>


                                    <div class="col-md-6">
                                        <input id="password" type="password"
                                            class="form-control @error('otp') is-invalid @enderror" name="otp" required>

                                        @error('otp')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="text-left">
                                    <button class="btn btn-primary btnhover me-2" id="verifyBtn">Verify</button>


                                    <a href="{{ route('resend.otp', ['email' => $email]) }}"
                                        class="m-l5 btn btn-secondary" id="resendBtn">
                                        <i class="fas fa-unlock-alt"></i> Resend code
                                    </a>

                                    <span id="countdown"
                                        style="margin-left: 10px; font-weight: bold; color: red;"></span>
                                </div>

                                <script>
                                    document.addEventListener("DOMContentLoaded", function() {
                                        let countdownTime = localStorage.getItem("otpCountdown") ? parseInt(
                                            localStorage.getItem("otpCountdown")) : 120;
                                        const verifyBtn = document.getElementById("verifyBtn");
                                        const resendBtn = document.getElementById("resendBtn");
                                        const countdownDisplay = document.getElementById("countdown");

                                        function updateCountdown() {
                                            if (countdownTime > 0) {
                                                verifyBtn.disabled = false; // Allow OTP verification
                                                resendBtn.disabled = true; // Disable resend button
                                                countdownDisplay.innerText = `OTP expires in ${countdownTime}s`;
                                                countdownTime--;
                                                localStorage.setItem("otpCountdown", countdownTime);
                                            } else {
                                                verifyBtn.disabled = true; // Disable OTP verification
                                                resendBtn.disabled = false; // Enable resend button
                                                countdownDisplay.innerText = "OTP expired. Request a new code.";
                                                localStorage.removeItem("otpCountdown");
                                                clearInterval(countdownInterval);
                                            }
                                        }

                                        let countdownInterval = setInterval(updateCountdown, 1000);
                                        updateCountdown();

                                        // When Resend OTP button is clicked
                                        resendBtn.addEventListener("click", function() {
                                            countdownTime = 120; // Reset countdown to 120 seconds
                                            localStorage.setItem("otpCountdown", countdownTime);
                                            resendBtn.disabled = true;
                                            countdownInterval = setInterval(updateCountdown, 1000);
                                        });
                                    });
                                </script>




                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Product END -->
    </section>
    <!-- contact area End-->
</div>


@endsection