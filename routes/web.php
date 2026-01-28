<?php

use App\Http\Controllers\Admin\AirportController;
use App\Http\Controllers\Admin\FlightController;
use App\Http\Controllers\User\BookingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\FlightController as AdminFlightController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\User\BookingController as UserBookingController;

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
    return view('auth.login');
});

Route::middleware(['auth'])->group(function () {
    // Admin Routes
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {

        Route::prefix('flights')->group(function () {
            Route::controller(FlightController::class)->group(function () {
                Route::get('/', 'index')->name('flights.index');
                Route::get('/table', 'getTable')->name('flights.table');
                Route::get('/create', 'create')->name('flights.create');
                Route::post('/store', 'store')->name('flights.store');
                Route::get('/{id}/edit', 'edit')->name('flights.edit');
                Route::put('/{id}/update', 'update')->name('flights.update');
                Route::delete('/{id}/destroy', 'destroy')->name('flights.destroy');
            });
        });

        Route::prefix('bookings')->group(function () {
            Route::controller(AdminBookingController::class)->group(function () {
                Route::get('/', 'index')->name('bookings.index');
                Route::get('/table', 'getTable')->name('bookings.table');
                Route::get('/{id}/show', 'show')->name('bookings.show');
                Route::patch('/{booking}/status', 'updateStatus')->name('bookings.updateStatus');
                Route::delete('/{booking}', 'destroy')->name('bookings.destroy');
            });
        });

        Route::prefix('airports')->group(function () {
            Route::controller(AirportController::class)->group(function () {
                Route::get('/', 'index')->name('airports.index');
                Route::get('/table', 'getTable')->name('airports.table');
                Route::get('/create', 'create')->name('airports.create');
                Route::post('/store', 'store')->name('airports.store');
                Route::get('/{id}/edit', 'edit')->name('airports.edit');
                Route::put('/{id}/update', 'update')->name('airports.update');
                Route::delete('/{id}/destroy', 'destroy')->name('airports.destroy');
            });
        });

        Route::prefix('airlines')->group(function () {
            Route::controller(\App\Http\Controllers\Admin\AirlineController::class)->group(function () {
                Route::get('/', 'index')->name('airlines.index');
                Route::get('/table', 'getTable')->name('airlines.table');
                Route::post('/store', 'store')->name('airlines.store');
                Route::get('/{id}/edit', 'edit')->name('airlines.edit');
                Route::put('/{id}/update', 'update')->name('airlines.update');
                Route::delete('/{id}/destroy', 'destroy')->name('airlines.destroy');
            });
        });

    });



    // User Routes
    Route::middleware('role:user')->prefix('user')->name('user.')->group(function () {

        Route::prefix('flights')->group(function () {
            Route::controller(FlightController::class)->group(function () {
                Route::get('/', 'userIndex')->name('flights.index');
                Route::get('/{id}', 'show')->name('flights.show');
            });
        });

        Route::prefix('bookings')->group(function () {
            Route::controller(UserBookingController::class)->group(function () {
                Route::get('/', 'index')->name('bookings.index');
                Route::get('/create/{flight}', 'create')->name('bookings.create');
                Route::post('/preview', 'preview')->name('bookings.preview');
                Route::post('/store', 'store')->name('bookings.store');
                Route::get('/seats/{flight}', 'getAvailableSeats')->name('bookings.seats');
                Route::get('/available-seats/{flight}', 'availableSeats')->name('bookings.available-seats');
                Route::get('/available-seats/{flight}', 'availableSeats')->name('bookings.available-seats');
                Route::delete('/{booking}', 'destroy')->name('bookings.destroy');
                Route::get('/{id}/modal', 'showModal')->name('bookings.modal');
                Route::get('/{booking}/ticket', 'printTicket')->name('bookings.ticket');
            });

            // Payment Routes
            Route::controller(\App\Http\Controllers\User\PaymentController::class)->prefix('payment')->name('payment.')->group(function () {
                Route::get('/history', 'history')->name('history');
                Route::get('/{bookingCode}', 'index')->name('index');
                Route::get('/{bookingCode}/success', 'success')->name('success');
                Route::get('/{bookingCode}/dev-pay', 'devPay')->name('dev_pay'); // Dev Bypass
                Route::post('/{bookingCode}/method', 'updateMethod')->name('update_method');
                Route::post('/{bookingCode}/upload', 'uploadProof')->name('upload');
            });
        });
    });

    // memberitahu laravel supaya halaman default setelah login yang dipakai ya 2 ini.
    Route::get('/redirect-role', function () {
        if (auth()->user()->hasRole('admin')) {
            return redirect()->route('admin.flights.index');
        }

        if (auth()->user()->hasRole('user')) {
            return redirect()->route('user.flights.index');
        }

        return abort(403);
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
