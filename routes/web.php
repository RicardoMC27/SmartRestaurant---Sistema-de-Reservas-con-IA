<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\HomeController;


/**Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
 **/


require __DIR__ . '/auth.php';


Route::middleware(['auth'])->group(function () {
    Route::get('/reservas/nueva', [ReservationController::class, 'create'])
        ->name('reservations.create');

    //Route::post('/reservas',        [ReservationController::class,'store'])->name('reservas.store');
    Route::post('/reservas',        [ReservationController::class, 'store'])->name('reservations.store');

    Route::post('/reservas/{reservation}/rate', [ReservationController::class, 'rate'])
    ->name('reservations.rate');


    Route::get('/mi-cuenta',        [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::post('/rating',          [RatingController::class, 'store'])->name('rating.store');
});

Route::get('/api/mesas-ocupadas', [ReservationController::class, 'busy'])
    ->name('reservations.busy');

Route::get('/', [HomeController::class, 'index'])->name('home');
