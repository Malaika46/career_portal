<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\CounselorController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminController;


/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/careers', [CareerController::class, 'index'])
    ->name('careers.index');

Route::get('/careers/compare', [CareerController::class, 'compare'])
    ->name('careers.compare');

Route::get('/careers/{slug}', [CareerController::class, 'show'])
    ->name('careers.show');

Route::get('/careers/{slug}/roadmap', [CareerController::class, 'roadmap'])
    ->name('careers.roadmap');

Route::get('/counselors', [CounselorController::class, 'index'])
    ->name('counselors.index');

Route::get('/counselors/{id}', [CounselorController::class, 'show'])
    ->name('counselors.show');

Route::get('/blog', [BlogController::class, 'index'])
    ->name('blog.index');

Route::get('/blog/{slug}', [BlogController::class, 'show'])
    ->name('blog.show');

Route::get('/quiz', [QuizController::class, 'index'])
    ->name('quiz.index');

Route::post('/quiz/submit', [QuizController::class, 'submit'])
    ->name('quiz.submit');

Route::get('/quiz/result', [QuizController::class, 'result'])
    ->name('quiz.result');


/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.post');
});


/*
|--------------------------------------------------------------------------
| OTP ROUTES
|--------------------------------------------------------------------------
*/

Route::post('/otp/send', [AuthController::class, 'sendOtp'])
    ->name('otp.send');

Route::post('/otp/verify', [AuthController::class, 'verifyOtp'])
    ->name('otp.verify');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


/*
|--------------------------------------------------------------------------
| STUDENT ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard.index');

    Route::get('/dashboard/bookings', [DashboardController::class, 'bookings'])
        ->name('dashboard.bookings');

    Route::get('/dashboard/progress', [DashboardController::class, 'progress'])
        ->name('dashboard.progress');

    Route::get('/dashboard/saved-careers', [DashboardController::class, 'savedCareers'])
        ->name('dashboard.saved-careers');

    Route::delete('/dashboard/bookings/{id}/cancel', [DashboardController::class, 'cancelBooking'])
        ->name('dashboard.bookings.cancel');


    /*
    |--------------------------------------------------------------------------
    | Booking Routes
    |--------------------------------------------------------------------------
    */

    Route::get('/bookings/create/{counselorId}', [BookingController::class, 'create'])
        ->name('dashboard.book.create');

    Route::post('/bookings/{counselorId}', [BookingController::class, 'store'])
        ->name('dashboard.book.store');

    Route::get('/bookings/confirm/{id}', [BookingController::class, 'confirm'])
        ->name('bookings.confirm');

    // Alias route
    Route::post('/booking/store/{counselorId}', [BookingController::class, 'store'])
        ->name('bookings.store');


    /*
    |--------------------------------------------------------------------------
    | Profile Routes
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [AuthController::class, 'profile'])
        ->name('profile');

    Route::post('/profile', [AuthController::class, 'updateProfile'])
        ->name('profile.update');
});


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [AdminController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AdminController::class, 'login'])
        ->name('login.post');


    Route::middleware('admin')->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/users', [AdminController::class, 'users'])
            ->name('users');


        /*
        |--------------------------------------------------------------------------
        | Booking Management
        |--------------------------------------------------------------------------
        */

        Route::get('/bookings', [AdminController::class, 'bookings'])
            ->name('bookings.index');

        Route::post('/bookings/{id}/status', [AdminController::class, 'updateBookingStatus'])
            ->name('bookings.status');


        /*
        |--------------------------------------------------------------------------
        | Counselor Management
        |--------------------------------------------------------------------------
        */

        Route::get('/counselors', [AdminController::class, 'counselors'])
            ->name('counselors.index');

        Route::post('/counselors', [AdminController::class, 'storeCounselor'])
            ->name('counselors.store');

        Route::put('/counselors/{id}', [AdminController::class, 'updateCounselor'])
            ->name('counselors.update');

        Route::delete('/counselors/{id}', [AdminController::class, 'destroyCounselor'])
            ->name('counselors.destroy');


        /*
        |--------------------------------------------------------------------------
        | Career Management
        |--------------------------------------------------------------------------
        */

        Route::get('/careers', [AdminController::class, 'careers'])
            ->name('careers.index');

        Route::post('/careers', [AdminController::class, 'storeCareer'])
            ->name('careers.store');

        Route::put('/careers/{id}', [AdminController::class, 'updateCareer'])
            ->name('careers.update');

        Route::delete('/careers/{id}', [AdminController::class, 'destroyCareer'])
            ->name('careers.destroy');


        /*
        |--------------------------------------------------------------------------
        | Blog Management
        |--------------------------------------------------------------------------
        */

        Route::get('/blogs', [AdminController::class, 'blogs'])
            ->name('blogs.index');

        Route::post('/blogs', [AdminController::class, 'storeBlog'])
            ->name('blogs.store');

        Route::put('/blogs/{id}', [AdminController::class, 'updateBlog'])
            ->name('blogs.update');

        Route::delete('/blogs/{id}', [AdminController::class, 'destroyBlog'])
            ->name('blogs.destroy');


        /*
        |--------------------------------------------------------------------------
        | Admin Logout
        |--------------------------------------------------------------------------
        */

        Route::post('/logout', [AdminController::class, 'logout'])
            ->name('logout');
    });
});