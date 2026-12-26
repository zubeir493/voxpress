<?php

use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\NarratorController as AdminNarratorController;
use App\Http\Controllers\Admin\PushSubscriptionController as AdminPushSubscriptionController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Narrator\CatalogController as NarratorCatalogController;
use App\Http\Controllers\Narrator\WorkspaceController as NarratorWorkspaceController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'redirectHome'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Notifications (shared by Admin & Narrator)
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    // Admin Routes
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/books', [AdminBookController::class, 'index'])->name('books.index');
        Route::get('/books/create', [AdminBookController::class, 'create'])->name('books.create');
        Route::post('/books', [AdminBookController::class, 'store'])->name('books.store');
        Route::get('/books/{book}/edit', [AdminBookController::class, 'edit'])->name('books.edit');
        Route::put('/books/{book}', [AdminBookController::class, 'update'])->name('books.update');
        Route::post('/books/{book}/release', [AdminBookController::class, 'release'])->name('books.release');
        Route::delete('/books/{book}', [AdminBookController::class, 'destroy'])->name('books.destroy');

        Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::post('/reviews/{book}/approve', [AdminReviewController::class, 'approve'])->name('reviews.approve');
        Route::post('/reviews/{book}/reject', [AdminReviewController::class, 'reject'])->name('reviews.reject');

        Route::get('/narrators', [AdminNarratorController::class, 'index'])->name('narrators.index');
        Route::get('/narrators/create', [AdminNarratorController::class, 'create'])->name('narrators.create');
        Route::post('/narrators', [AdminNarratorController::class, 'store'])->name('narrators.store');
        Route::get('/narrators/{narrator}/edit', [AdminNarratorController::class, 'edit'])->name('narrators.edit');
        Route::put('/narrators/{narrator}', [AdminNarratorController::class, 'update'])->name('narrators.update');
        Route::delete('/narrators/{narrator}', [AdminNarratorController::class, 'destroy'])->name('narrators.destroy');

        Route::post('/push-subscriptions', [AdminPushSubscriptionController::class, 'store'])->name('push.store');
        Route::delete('/push-subscriptions', [AdminPushSubscriptionController::class, 'destroy'])->name('push.destroy');
        Route::post('/push-subscriptions/test', [AdminPushSubscriptionController::class, 'test'])->name('push.test');
    });

    // Narrator / Recitor Routes
    Route::prefix('studio')->name('narrator.')->middleware('role:narrator')->group(function () {
        Route::get('/catalog', [NarratorCatalogController::class, 'index'])->name('catalog.index');
        Route::post('/catalog/{book}/claim', [NarratorCatalogController::class, 'claim'])->name('catalog.claim');

        Route::get('/workspace', [NarratorWorkspaceController::class, 'index'])->name('workspace.index');
        Route::post('/workspace/{book}/submit', [NarratorWorkspaceController::class, 'submit'])->name('workspace.submit');
        Route::post('/workspace/{book}/release', [NarratorWorkspaceController::class, 'release'])->name('workspace.release');
    });
});
