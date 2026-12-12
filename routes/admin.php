<?php

use App\Http\Controllers\Backend\BatchesController;
use App\Http\Controllers\Backend\ClassesController;
use App\Http\Controllers\Backend\ClassSchedulesController;
use App\Http\Controllers\Backend\CourseInstructorsController;
use App\Http\Controllers\Backend\CoursesController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\EnrollmentsController;
use App\Http\Controllers\Backend\InstructorsController;
use App\Http\Controllers\Backend\PaymentsController;
use App\Http\Controllers\Backend\PolicyPagesController;
use App\Http\Controllers\Backend\ProductCategoriesController;
use App\Http\Controllers\Backend\ProductsController;
use App\Http\Controllers\Backend\ProfileController;
use App\Http\Controllers\Backend\SettingsController;
use App\Http\Controllers\Backend\SlidersController;
use App\Http\Controllers\Backend\StudentsController;
use App\Http\Controllers\Backend\SubjectsController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::controller(DashboardController::class)->group(function () {
        Route::get('/login', 'login')->name('login');
        Route::post('/login', 'authenticate')->name('login.submit');
    });

    Route::middleware('admin.auth')->group(function () {
        Route::controller(DashboardController::class)->group(function () {
            Route::get('/dashboard', 'index')->name('dashboard');
            Route::post('/logout', 'logout')->name('logout');
        });

        Route::controller(ClassesController::class)->prefix('classes')->name('classes.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('/{academicClass}', 'update')->name('update');
            Route::delete('/{academicClass}', 'destroy')->name('destroy');
        });

        Route::controller(SubjectsController::class)->prefix('subjects')->name('subjects.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('/{subject}', 'update')->name('update');
            Route::delete('/{subject}', 'destroy')->name('destroy');
        });

        Route::controller(BatchesController::class)->prefix('batches')->name('batches.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('/{batch}', 'update')->name('update');
            Route::delete('/{batch}', 'destroy')->name('destroy');
        });

        Route::controller(CoursesController::class)->prefix('courses')->name('courses.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{course}/edit', 'edit')->name('edit');
            Route::put('/{course}', 'update')->name('update');
            Route::delete('/{course}', 'destroy')->name('destroy');
        });

        Route::controller(CourseInstructorsController::class)->prefix('course-instructors')->name('course-instructors.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('/{course}', 'update')->name('update');
            Route::delete('/{course}', 'destroy')->name('destroy');
        });

        Route::controller(InstructorsController::class)->prefix('instructors')->name('instructors.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{instructor}/edit', 'edit')->name('edit');
            Route::put('/{instructor}', 'update')->name('update');
            Route::delete('/{instructor}', 'destroy')->name('destroy');
        });

        Route::controller(StudentsController::class)->prefix('students')->name('students.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{student}', 'show')->name('show');
            Route::get('/{student}/edit', 'edit')->name('edit');
            Route::put('/{student}', 'update')->name('update');
            Route::delete('/{student}', 'destroy')->name('destroy');
            Route::post('/{student}/enroll', 'enroll')->name('enroll');
            Route::post('/{student}/enrollments/{enrollment}/toggle-skip-month', 'toggleSkipMonth')->name('enrollments.toggle-skip-month');
            Route::delete('/{student}/enrollments/{enrollment}', 'removeEnrollment')->name('enrollments.destroy');
            Route::post('/{student}/payments', 'recordPayment')->name('payments.store');
            Route::delete('/{student}/payments/{payment}', 'destroyPayment')->name('payments.destroy');
        });

        Route::controller(PolicyPagesController::class)->group(function () {
            Route::get('/terms-and-conditions', 'terms')->name('pages.terms');
            Route::put('/terms-and-conditions', 'updateTerms')->name('pages.terms.update');
            Route::get('/refund-policy', 'refund')->name('pages.refund');
            Route::put('/refund-policy', 'updateRefund')->name('pages.refund.update');
        });

        Route::controller(EnrollmentsController::class)->prefix('enrollments')->name('enrollments.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{course}', 'show')->name('show');
        });

        Route::controller(PaymentsController::class)->group(function () {
            Route::get('/payments', 'index')->name('payments.index');
            Route::get('/due-payments', 'duePayments')->name('due-payments.index');
        });

        Route::controller(ProductCategoriesController::class)->prefix('product-categories')->name('product-categories.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('/{productCategory}', 'update')->name('update');
            Route::delete('/{productCategory}', 'destroy')->name('destroy');
        });

        Route::controller(ProductsController::class)->prefix('products')->name('products.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{product}', 'show')->name('show');
            Route::get('/{product}/edit', 'edit')->name('edit');
            Route::put('/{product}', 'update')->name('update');
            Route::delete('/{product}', 'destroy')->name('destroy');
            Route::post('/{product}/purchase', 'purchase')->name('purchase');
            Route::delete('/{product}/purchases/{purchase}', 'destroyPurchase')->name('purchases.destroy');
        });

        Route::controller(ClassSchedulesController::class)->prefix('schedules')->name('schedules.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('/{classSchedule}', 'update')->name('update');
            Route::patch('/{classSchedule}/status', 'updateStatus')->name('status');
            Route::delete('/{classSchedule}', 'destroy')->name('destroy');
        });

        Route::controller(SlidersController::class)->prefix('sliders')->name('sliders.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('/{slider}', 'update')->name('update');
            Route::patch('/{slider}/status', 'updateStatus')->name('status');
            Route::delete('/{slider}', 'destroy')->name('destroy');
        });

        Route::controller(ProfileController::class)->prefix('profile')->name('profile.')->group(function () {
            Route::get('/', 'edit')->name('edit');
            Route::put('/', 'update')->name('update');
            Route::put('/password', 'updatePassword')->name('password');
        });

        Route::controller(SettingsController::class)->prefix('settings')->name('settings.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::put('/', 'update')->name('update');
        });
    });
});
