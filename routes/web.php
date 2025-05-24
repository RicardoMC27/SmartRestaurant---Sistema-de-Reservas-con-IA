<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;


/* ─────────────  Públicas  ───────────── */
//Route::get('/', fn () => view('welcome'))->name('home');
Route::get('/', [HomeController::class, 'index'])->name('home');


/* ─────────────  Auth (Breeze) ───────── */
require __DIR__.'/auth.php';

/* ─────────────  Privadas  ───────────── */
Route::middleware('auth')->group(function () {

    /* ── Reservas ─────────────────────── */
    Route::get ('/reservas/crear',      [ReservationController::class,'create'])->name('reservations.create');
    Route::post('/reservas',            [ReservationController::class,'store' ])->name('reservations.store');
    Route::get ('/reservas/busy',       [ReservationController::class,'busy'  ])->name('reservations.busy');
    Route::post('/reservas/{reservation}/rate',
                                         [ReservationController::class,'rate' ])->name('reservations.rate');

    /* ── Panel usuario (/mi-cuenta) ───── */
    Route::get('/mi-cuenta', [UserController::class,'dashboard'])->name('user.dashboard');
});
