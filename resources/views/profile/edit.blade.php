@extends('layouts.app')
@section('content')

<div class="page-content bg-white">
    <!-- contact area -->
    <div class="content-block">
        <!-- Browse Jobs -->
        <section class="content-inner bg-white">
            <div class="container">
                <div class="row">
                    <div class="col-xl-3 col-lg-4 m-b30">
                        <div class="sticky-top">
                            <div class="shop-account">
                                <div class="account-detail text-center">
                                    <div class="my-image">
                                        <a href="javascript:void(0);">
                                            <!-- <img alt="" src="{{  asset('assets/images/profile3.jpg') }}"> -->
                                            <img alt=""
                                                src="{{ optional($user->profile)->profile_picture ? asset('profile/' . $user->profile->profile_picture) : asset('assets/images/profile1.jpg') }}"
                                                style="width: 150px; height: 150px; border-radius: 50%;">
                                        </a>
                                    </div>
                                    <div class="account-title">
                                        <div class="">
                                            <h4 class="m-b5"><a href="javascript:void(0);">{{ $user->name}}</a></h4>
                                            <p class="m-b0"><a href="javascript:void(0);">{{ $user->email}}</a></p>
                                        </div>
                                    </div>
                                </div>
                                <ul class="account-list">
                                    <li>
                                        <a href="my-profile.html" class="active"><i class="far fa-user"
                                                aria-hidden="true"></i>
                                            <span>Profile</span></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="flaticon-shopping-cart-1"></i>
                                            <span>My Cart</span></a>
                                    </li>
                                    <li>
                                        <a href="wishlist.html"><i class="far fa-heart" aria-hidden="true"></i>
                                            <span>Wishlist</span></a>
                                    </li>
                                    <li>
                                        <a href="books-grid-view.html"><i class="fa fa-briefcase"
                                                aria-hidden="true"></i>
                                            <span>Shop</span></a>
                                    </li>

                                    <li>
                                        <a href="{{shop-login.html}}"><i class="fas fa-sign-out-alt"
                                                aria-hidden="true"></i>
                                            <span>Log Out</span></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-9 col-lg-8 m-b30">
                        <div class="shop-bx shop-profile">
                            <div class="shop-bx-title clearfix">
                                <h5 class="text-uppercase">Profile Information </h5>
                            </div>
                            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">

                                @csrf
                                @method('PUT')

                                <div class="row m-b30">
                                    <div class="col-lg-6 col-md-6">
                                        <div class="mb-3">
                                            <label for="formcontrolinput1" class="form-label">Profile Picture:</label>
                                            <input type="file" name="profile_picture" class="form-control"
                                                id="formcontrolinput1">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6">
                                        <div class="mb-3">
                                            <label for="formcontrolinput1" class="form-label">Your Name:</label>
                                            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                                class="form-control" id="formcontrolinput1" placeholder="Your name">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6">
                                        <div class="mb-3">
                                            <label for="formcontrolinput2" class="form-label">Email address:</label>
                                            <input type="text" value="{{ old('email', $user->name) }}" name="email"
                                                class="form-control" id="formcontrolinput2" placeholder="Email Address"
                                                readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6">
                                        <div class="mb-3">
                                            <label for="formcontrolinput3" class="form-label">Phone number:</label>
                                            <input type="text" name="phone"
                                                value="{{ old('phone', $user->profile->phone ?? '') }}"
                                                class="form-control" id="formcontrolinput3" placeholder="Phone number">
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12">
                                        <div class="mb-3">
                                            <label for="formcontrolinput4" class="form-label">Address:</label>
                                            <input type="text" name="address"
                                                value="{{ old('address', $user->profile->address ?? '') }}"
                                                class="form-control" id="formcontrolinput4" placeholder="Address">
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12">

                                        <div class="mb-3">
                                            <label for="exampleFormControlTextarea" class="form-label ">Bio:</label>
                                            <textarea class="form-control" name="bio" id="exampleFormControlTextarea"
                                                rows="5">
                                            {{ old('bio', $user->profile->bio ?? '') }}
                                            </textarea>
                                        </div>
                                    </div>

                                    <div class="col-lg-12 col-md-12">
                                        <button type="submit" class="btn btn-primary btnhover">Save Settings</button>
                                    </div>
                                </div>


                            </form>


                            <div class="shop-bx-title clearfix">
                                <h5 class="text-uppercase">Password Update</h5>
                            </div>
                            <form action="{{ route('password.update') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-lg-12 col-md-12">
                                        <div class="mb-3">
                                            <label for="formcontrolinput5" class="form-label">Current password:</label>
                                            <input type="password" class="form-control" name="current_password"
                                                id="formcontrolinput5" placeholder="Enter current password">
                                            <span class="text-danger">@error('current_password') {{ $message }}
                                                @enderror</span>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6">
                                        <div class="mb-3">
                                            <label for="formcontrolinput6" class="form-label">New password:</label>
                                            <input type="text" class="form-control" name="new_password"
                                                id="formcontrolinput6" placeholder="Enter new password">
                                            <span class="text-danger">@error('new_password') {{ $message }}
                                                @enderror</span>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6">
                                        <div class="mb-3">
                                            <label for="formcontrolinput7" class="form-label">Confirm password:</label>
                                            <input type="password" class="form-control" name="new_password_confirmation"
                                                id="formcontrolinput7" placeholder="Confirm password">
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary btnhover">Update Password</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Browse Jobs END -->
    </div>
</div>


@endsection