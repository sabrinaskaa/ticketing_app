<?php

use App\Http\Controllers\ProfileController;
use App\Models\Event;
use App\Models\Order;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\TiketController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', ['events' => Event::with('kategori', 'tikets')->orderBy('tanggal_waktu')->get()]);
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/user/dashboard', function () {
        return view('user.dashboard', ['events' => Event::with('kategori', 'tikets')->orderBy('tanggal_waktu')->get()]);
    })->name('user.dashboard');
    Route::get('/user/history', function () {
        return view('user.history', [
            'orders' => Order::with('event', 'detailOrders.tiket')->where('user_id', auth()->id())->latest('order_date')->get(),
        ]);
    })->name('user.history');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Category Management
        Route::resource('categories', CategoryController::class);

        // Event Management
        Route::resource('events', EventController::class);

        // Tiket Management 
        Route::resource('tickets', TiketController::class);

        Route::get('/history', function () {
            return view('admin.history', ['orders' => Order::with('user', 'event', 'detailOrders.tiket')->latest('order_date')->get()]);
        })->name('history.index');
    });
});

require __DIR__.'/auth.php';
