<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\CheckToken;

Route::get('/', function () {
    return redirect()->route('login');
});

// ==========================================
// ROUTE PUBLIK (Tidak perlu login)
// ==========================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'processLogin']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'processRegister']);


// ==========================================
// ROUTE PRIVAT (Wajib login, dilindungi Middleware)
// ==========================================
Route::middleware([CheckToken::class])->group(function () {
    
    // Route Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // --- Route Dashboard Admin ---
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/books', [AdminController::class, 'store'])->name('admin.books.store');
    Route::delete('/admin/books/{id}', [AdminController::class, 'destroy'])->name('admin.books.destroy');
    Route::put('/admin/books/{id}', [AdminController::class, 'update'])->name('admin.books.update');
    Route::get('/admin/fines', [AdminController::class, 'fines'])->name('admin.fines');
    Route::put('/admin/fines/{id}/pay', [AdminController::class, 'payFine'])->name('admin.fines.pay');

    // --- Route Dashboard Member ---
    Route::get('/member/dashboard', [MemberController::class, 'index'])->name('member.dashboard');
    Route::post('/member/borrow/{id}', [MemberController::class, 'borrow'])->name('member.borrow');
    Route::get('/member/history', [MemberController::class, 'history'])->name('member.history');
    Route::put('/member/return/{id}', [MemberController::class, 'returnBook'])->name('member.return');
    Route::put('/member/update-password', [MemberController::class, 'updatePassword'])->name('member.update_password');
    Route::post('/member/reviews', [MemberController::class, 'storeReview'])->name('member.reviews.store');
    Route::get('/member/books/{id}/reviews', [MemberController::class, 'bookReviews'])->name('member.book.reviews');
    
});