@extends('layouts.app')

@section('content')

<div class="page-content">
    <!-- inner page banner -->
    <div class="dz-bnr-inr overlay-secondary-dark dz-bnr-inr-sm"
        style="background-image:url(images/background/bg3.jpg);">
        <div class="container">
            <div class="dz-bnr-inr-entry">
                <h1>Confirm Code</h1>
                <nav aria-label="breadcrumb" class="breadcrumb-row">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html"> Home</a></li>
                        <li class="breadcrumb-item">Confirm Code</li>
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
                                href="{{route('sign-up')}}">CREATE AN ACCOUNT</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 mb-4">
                    <div class="login-area">
                        <div class="tab-content nav">

                            <!-- start of form  -->
                            <form id="login" method="POST" action="{{ route('submitPasswordResetCode') }}"
                                class="tab-pane active col-12">
                                @csrf
                                <h4 class="text-secondary">Password reset</h4>
                                <p class="font-weight-600">Input code sent to you, to confirm</p>

                                <div class="mb-4">


                                    <input id="email" type="hidden" name="user_email" value="{{ $email }}"
                                        class="form-control @error('user_email') is-invalid @enderror">

                                </div>
                                <div class="mb-4">
                                    <label for="password" class="col-md-4 col-form-label text-md-end">CODE *</label>
                                    <div class="col-md-6">
                                        <input id="password" type="text"
                                            class="form-control @error('code') is-invalid @enderror" name="code"
                                            required>
                                    </div>
                                </div>

                                <div class="text-left mt-2">
                                    <button class="btn btn-primary btnhover me-2">Verify</button>

                                    <a href="{{ route('resend.code', ['email' => $email]) }}">Resend Code</a>
                                    <!-- <button class="btn btn-primary btnhover me-2">Resend Code</button> -->
                                </div>

                            </form>
                            <!-- end of form  -->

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