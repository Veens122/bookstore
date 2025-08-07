<?php

use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\userController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return View('about');
})->name('about');

// Register view
Route::get('/sign-up', [userController::class, 'signUp'])->name('sign-up');

// submit regitration form route
Route::post('/create-user', [userController::class, 'createUser'])->name('create-user');

// OTP verification route
Route::get('/verify-otp/{email}', [userController::class, 'showOtpForm'])->name('verify.otp');

Route::post('/verify-otp/{email}/submit', [userController::class, 'submitOtp'])->name('verify.otp.submit');

// route for resend otp

Route::get('/resend-otp/{email}', [UserController::class, 'resendOtp'])->name('resend.otp');


// Forgot password view
Route::get('/forget-password', [ForgotPasswordController::class, 'forgetPassword'])->name('forgetPassword');

// submit forget password form
Route::post('forget-password', [ForgotPasswordController::class, 'forgotPassword'])->name('forgotPassword.email');

Route::get('confirm-code', [ForgotPasswordController::class, 'confirmCode'])->name('confirmCode.email');

Route::post('submit-password-reset-code', [ForgotPasswordController::class, 'submitPasswordResetCode'])->name('submitPasswordResetCode');

// Reset password
Route::get('/password-reset', [ForgotPasswordController::class, 'passwordReset'])->name('password-reset');

// Create new password
Route::post('/create-new-password', [ForgotPasswordController::class, 'createNewPassword'])->name('create.new-password');

Route::get('/resend.code/{email}/send', [ForgotPasswordController::class, 'resendCode'])->name('resend.code');

// Blog routee
Route::get('/blogs', [userController::class, 'blogs'])->name('blogs');

// Bokk route
Route::get('/books', [userController::class, 'books'])->name('books');

// Book details route
Route::get('/books-details/{id}', [userController::class, 'bookDetails'])->name('books.details');

// Show category
Route::get('/category/{slug}', [userController::class, 'showBooksCategory'])->name('category.books');



// payment route

Route::post('/pay', [App\Http\Controllers\PaymentController::class, 'redirectToGateway'])->name('pay');

Route::get('/payment/callback', [App\Http\Controllers\PaymentController::class, 'handleGatewayCallback']);

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::post('logout', [HomeController::class, 'logout'])->name('logout');

// Admin Dashboard
Route::middleware(['auth', 'isAdmin'])->prefix('admin')->group(function () {
    Route::get('dashboard', [AdminController::class, 'admin_dashboard'])->name('admin.dashboard');

    // user list route
    Route::get('/user/user-list', [AdminController::class, 'userList'])->name('user.user-list');

    // to ban user
    Route::patch('/user/{user}/ban', [AdminController::class, 'banUser'])->name('user.ban');

    // to unban user
    Route::patch('/user/{user}/unban', [AdminController::class, 'unbanUser'])->name('user.unban');


    // create a new category
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');

    //store a new category
    Route::post('/categories/create', [CategoryController::class, 'store'])->name('categories.store');

    // CLASS WORK
    // Display all categories
    // Create route to display all categories define the controller class method in the categoryController Return category by latest and paginate by 5

    // Create route to display all categories
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

    // delete a category
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('category.destroy');

    // edit a category
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');

    // Retrieve a category
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');

    // show book create form
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');

    Route::post('/books', [BookController::class, 'store'])->name('books.store');

    // show all books
    Route::get('/admin/books', [BookController::class, 'index'])->name('books.book-list');

    // delete route
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');

    // edit route
    Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');

    // update route
    Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');

    // soft delete route
    Route::get('/trashed-books', [BookController::class, 'trashedBooks'])->name('books.trash');
    Route::patch('books/{book}restore', [BookController::class, 'restore'])->name('books.restore');
    Route::delete('books/{book}force-delete', [BookController::class, 'forceDelete'])->name('books.force-delete');

    // Transaction route
    Route::get('/transactions', [AdminController::class, 'transactions'])->name('admin.transactions');

    // Book order route
    Route::get('/order/order_list', [AdminController::class, 'orderList'])->name('admin.order.order_list');

    Route::post('/admin/order/{id}/update', [AdminController::class, 'updateStatus'])->name('admin.book_orders.update_status');

    // Approve route
    Route::post('/admin/transaction/{id}/approve', [AdminController::class, 'approveTransaction'])->name('admin.transactions.approve');

    // Decline route
    Route::post('/admin/transaction/{id}/decline', [AdminController::class, 'declineTransaction'])->name('admin.transactions.decline');
});




Route::middleware(['auth',])->prefix('user')->group(function () {
    Route::get('dashboard', [userController::class, 'user_dashboard'])->name('user.dashboard');
});

// profile route
Route::get('profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');

// profile submit route


Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

Route::post('update-password', [ProfileController::class, 'updatePassword'])->name('password.update');

// Book category route