<?php

use App\Models\Event;
use App\Models\Kategori;
use App\Models\Order;
use App\Models\Tiket;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

// Module 1-5: seed data display and admin layout. CRUD and orders are subsequent modules.
Route::get('/', function () {
    return view('welcome', ['events' => Event::with('kategori', 'tikets')->orderBy('tanggal_waktu')->get()]);
})->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return auth()->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.dashboard');
    })->name('dashboard');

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
