<?php

namespace App\Http\Controllers;

use App\Mail\OtpMail;
use App\Models\Blog;
use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class userController extends Controller
{
    //
    public function signUp()
    {
        return view('auth.register');
    }

    public function createUser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email|max:255',
            'password' => 'required|min:5|max:40',
            'confirm_password' => 'required|min:5|max:40|same:password',
        ], [
            "email.unique" => "This email is already registered. Please use a different email.",
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);

        // Generate OTP & Expiry
        $user->email_verification_otp = rand(100000, 999999);
        $user->otp_expires_at = now()->addMinutes(2); // OTP valid for 2 minutes
        $user->save();

        // Send OTP via Email
        Mail::to($user->email)->send(new OtpMail($user->email_verification_otp));

        return redirect()->route('verify.otp', ['email' => $user->email]);
    }


    public function user_dashboard()
    {
        return view('welcome');
    }

    public function showOtpForm($email)
    {
        // dd($email);
        return view('auth.verify-otp', compact('email'));
    }

    public function submitOTP(Request $request, $email)
    {
        $request->validate([
            'otp' => 'required|numeric|digits:6'
        ]);

        $user = User::where('email', $email)
            ->where('email_verification_otp', $request->otp)
            ->where('otp_expires_at', '>=', now()) // Ensure OTP is still valid
            ->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Invalid or expired OTP. Please request a new one.');
        }

        // Mark email as verified
        $user->email_verified_at = now();
        $user->email_verification_otp = null;
        $user->otp_expires_at = null;
        $user->save();

        return redirect()->route('login')->with('message', 'Email verified successfully. Please login.');
    }



    public function resendOtp($email)
    {
        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('login')->with('error', 'User not found');
        }

        // Check if OTP was recently requested (2-minute cooldown)
        if ($user->otp_expires_at && now()->diffInSeconds($user->otp_expires_at) > 120) {
            return redirect()->back()->with('error', 'Please wait before requesting another OTP');
        }

        // Generate new OTP and set expiration
        $user->email_verification_otp = rand(100000, 999999);
        $user->otp_expires_at = now()->addMinutes(2);
        $user->save();

        // Send new OTP via email
        Mail::to($user->email)->send(new OtpMail($user->email_verification_otp));

        return redirect()->back()->with('message', 'A new OTP has been sent to your email.');
    }

    // blog view
    public function blogs()
    {
        // $blogs = Blog::latest()->get(); //Lazy loading
        $blogs = Blog::with('category', 'user')->latest()->get(); //Eager loading -t loads everything at once
        $blogs = Blog::with(['category', 'user'])->orderBy('created_at', 'desc')->get();

        $blogs = Blog::with(['category', 'user'])->oldest()->get();

        $publishedBlogs = Blog::with(['category', 'user'])->where('status', 'published')->get();

        $blogs = Blog::with(['category', 'user'])->limit(5)->get();

        // $blogs = Blog::with(['category', 'user'])->take(5)->get();

        // $blogs = Blog::with(['category', 'user'])->inRandomOrder()->limit(4)->get();

        // $blogs = Blog::with(['category', 'user'])->where('created_at', today())->get();

        $blogs = Blog::with(['category', 'user'])->count();

        $blogs = Blog::with(['category', 'user'])
            ->select('category_id')
            ->latest()
            ->distinct()
            ->get();

        $blogs = Blog::with(['category', 'user'])->count();

        $blogs = Blog::with(['category', 'user'])->$blogs = Blog::with('category', 'user')->latest()->paginate(10);
        return view('blogs', compact('blogs'));
    }

    // 
    public function books()
    {
        // $books = Book::with('category')->paginate(12);

        return view('books');
    }

    // Books details
    public function bookDetails($id)
    {
        $book = Book::findOrFail($id);

        $relatedBooks = Book::where('category_id', $book->category_id)
            ->where('id', '!=', $book->id)
            ->limit(3)
            ->get();

        if ($relatedBooks->isEmpty()) {
            $relatedBooks = Book::where('id', '!=', $book->id)
                ->inRandomOrder()
                ->limit(3)
                ->get();
        }
        return view('books-details', compact('book', 'relatedBooks'));
    }


    // Show books by category
    public function showBooksCategory($slug)
    {
        Category::all()->each(function ($category) {
            $category->slug = Str::slug($category->name);
            $category->save();
        });


        $category = Category::where('slug', $slug)->firstOrFail();
        $books = $category->books()->paginate(12);
        return view('books-by-category', compact('category', 'book'));
    }
}
