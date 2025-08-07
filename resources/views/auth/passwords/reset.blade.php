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
                        <li class="breadcrumb-item">RESET PASSWORD</li>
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
                            <form id="login" method="POST" action="{{ route('create.new-password') }}"
                                class="tab-pane active col-12">
                                @csrf
                                <h4 class="text-secondary">PASSWORD RESET</h4>
                                <p class="font-weight-600">Enter a new password</p>

                                <div class="mb-4">
                                    <input type="hidden" name="user_email" value="{{ $email }}">
                                </div>
                                <div class="mb-4">

                                    <label for="password"
                                        class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                                    <div class="col-md-6">
                                        <input id="password" type="password"
                                            class="form-control @error('password') is-invalid @enderror" name="password"
                                            required autocomplete="current-password">

                                    </div>

                                    <label for="confirm_password"
                                        class="col-md-4 col-form-label text-md-end">{{ __('Confirm Password') }}</label>

                                    <div class="col-md-6">
                                        <input id="confirm_password" type="password"
                                            class="form-control @error('password') is-invalid @enderror"
                                            name="confirm_password" required>

                                    </div>
                                </div>
                                <div class="text-left">
                                    <button class="btn btn-primary btnhover me-2">Reset</button>
                                    <a href="{{ route('login') }}" class="m-l5"><i class="fas fa-unlock-alt"></i>
                                        login</a>
                                </div>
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