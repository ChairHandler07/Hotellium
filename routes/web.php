<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AdminController::class, 'home']);
Route::get('/home', [AdminController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [BookingController::class, 'index'])->name('dashboard');

    Route::get('/bookings', function () {
        if (Auth::user()->usertype === 'admin') {
            return redirect()->route('admin.bookings');
        }
        return redirect()->route('dashboard');
    })->name('bookings.index');

    Route::get('/room/{room}/book', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::post('/bookings/{booking}/delete', [BookingController::class, 'destroy'])->name('bookings.delete');

    Route::post('/bookings/{booking}/review', [ReviewController::class, 'store'])->name('reviews.store');
});

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/create_room', [AdminController::class, 'create_room']);
    Route::post('/add_room', [AdminController::class, 'add_room']);
    Route::get('/view_room', [AdminController::class, 'view_room']);
    Route::get('/room_delete/{id}', [AdminController::class, 'room_delete']);
    Route::get('/room_update/{id}', [AdminController::class, 'room_update']);
    Route::post('/edit_room/{id}', [AdminController::class, 'edit_room']);

    Route::get('/admin-bookings', [AdminController::class, 'bookings'])->name('admin.bookings');
    Route::post('/admin-bookings/{id}/status', [AdminController::class, 'updateBookingStatus'])->name('admin.bookings.status');
    Route::post('/admin-bookings/{id}/delete', [AdminController::class, 'deleteBooking'])->name('admin.bookings.delete');

    Route::get('/admin-inquiries', [AdminController::class, 'inquiries'])->name('admin.inquiries');
    Route::post('/admin-inquiries/{id}/read', [AdminController::class, 'markInquiryRead'])->name('admin.inquiries.read');
});
