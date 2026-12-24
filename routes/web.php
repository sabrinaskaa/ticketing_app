<?php

use App\Http\Controllers\ProfileController;
use App\Models\Event;
use App\Models\Kategori;
use App\Models\Order;
use App\Models\Tiket;
use App\Http\Controllers\Admin\DashboardController;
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
        Route::get('/dashboard', function () {
            return view('admin.dashboard', [
                'kategoriCount' => Kategori::count(),
                'eventCount' => Event::count(),
                'ticketCount' => Tiket::count(),
                'orderCount' => Order::count(),
            ]);
        })->name('dashboard');
        Route::get('/kategori', function () {
            return view('admin.kategori', ['kategoris' => Kategori::withCount('events')->get()]);
        })->name('kategori.index');
        Route::get('/events', function () {
            return view('admin.events', ['events' => Event::with('kategori', 'tikets')->get()]);
        })->name('events.index');
        Route::get('/history', function () {
            return view('admin.history', ['orders' => Order::with('user', 'event', 'detailOrders.tiket')->latest('order_date')->get()]);
        })->name('history.index');
    });

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('index');
    });
});

require __DIR__.'/auth.php';
