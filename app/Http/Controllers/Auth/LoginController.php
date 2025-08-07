<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpMail;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    // protected $redirectTo = '/home';
    public function authenticated()
    {
        $user = Auth::user();

        // check if user is active
        if ($user->active == 0) {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Your account has been banned, please contact admin');
        }

        if (in_array($user->role_as, ['1', '2', '3'])) {
            return redirect('admin/dashboard')->with('message', 'Welcome to admin dashboard');
        } elseif (Auth::user()->role_as == "0") {
            $user = Auth::user();

            // to check if the user's email is verified
            if (!$user->email_verified_at) {
                $email_verification_otp = rand(100000, 999999);

                // $user->update([
                //     'email_verification_otp' => $email_verification_otp,
                // ]);
                $user->email_verification_otp = $email_verification_otp;
                $user->save();



                Mail::to($user->email)->send(new OtpMail($user->email_verification_otp));
                Auth::logout();
                return redirect()->route('verify.otp', ['email' => $user->email])->with('error', 'Email not verified, please enter the OTP sent to your email');
            }
            return redirect()->intended(route('user.dashboard'))->with('success', 'logged in successfully');
        }
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
}
