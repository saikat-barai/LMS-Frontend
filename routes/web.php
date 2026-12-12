<?php

use App\Http\Controllers\Frontend\CoursesController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\InstructorsController;
use App\Http\Controllers\Frontend\PagesController;
use App\Http\Controllers\Frontend\ProductsController;
use App\Http\Controllers\Frontend\StudentsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/courses', [CoursesController::class, 'index'])->name('courses');
Route::get('/courses/{course:slug}', [CoursesController::class, 'show'])->name('courses.show');
Route::post('/courses/{course:slug}/enroll', [CoursesController::class, 'enroll'])->name('courses.enroll');
Route::get('/instructors', [InstructorsController::class, 'index'])->name('instructors');
Route::get('/products', [ProductsController::class, 'index'])->name('products');
Route::get('/exams', [PagesController::class, 'exams'])->name('exams');
Route::get('/ebooks', [PagesController::class, 'ebooks'])->name('ebooks');
Route::get('/terms-and-conditions', [PagesController::class, 'terms'])->name('policies.terms');
Route::get('/refund-policy', [PagesController::class, 'refund'])->name('policies.refund');

Route::prefix('student')->name('student.')->controller(StudentsController::class)->group(function () {
    Route::get('/login', 'login')->name('login');
    Route::post('/login', 'authenticate')->name('login.submit');
    Route::post('/logout', 'logout')->name('logout');
    Route::get('/register', 'register')->name('register');
    Route::post('/register', 'registerStore')->name('register.store');
    Route::get('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/courses', 'courses')->name('courses');
    Route::get('/exams', 'exams')->name('exams');
    Route::get('/resources', 'resources')->name('resources');
    Route::get('/orders', 'orders')->name('orders');
    Route::get('/orders/details', 'orderDetails')->name('orders.details');
    Route::get('/notifications', 'notifications')->name('notifications');
    Route::get('/profile', 'profile')->name('profile');
    Route::put('/profile', 'profileUpdate')->name('profile.update');
    Route::put('/profile/password', 'passwordUpdate')->name('profile.password');
    Route::get('/classroom', 'classroom')->name('classroom');
    Route::get('/exam-room', 'examRoom')->name('exam.room');
});
