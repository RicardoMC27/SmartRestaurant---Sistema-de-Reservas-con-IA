<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/* ─ Controllers ─ */
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DishController;

use App\Models\Dish;

/* ─────────────  Públicas  ───────────── */

Route::get('/', [HomeController::class, 'index'])->name('home');

/* ─────────────  Auth (Breeze) ───────── */
require __DIR__ . '/auth.php';

/* ─────────────  Privadas (usuario) ───────────── */
Route::middleware('auth')->group(function () {

    /* —— Alias viejo “/dashboard” —— */
    Route::get('/dashboard', fn() => redirect()->route('user.dashboard'))
        ->name('dashboard');

    /* —— Panel usuario —— */
    Route::get('/mi-cuenta', [UserController::class, 'dashboard'])
        ->name('user.dashboard');

    /* —— Reservas —— */
    Route::get('/reservas/crear', [ReservationController::class, 'create'])
        ->name('reservations.create');
    Route::post('/reservas',       [ReservationController::class, 'store'])
        ->name('reservations.store');
    Route::get('/reservas/busy',  [ReservationController::class, 'busy'])
        ->name('reservations.busy');
    Route::post(
        '/reservas/{reservation}/rate',
        [ReservationController::class, 'rate']
    )->name('reservations.rate');
    Route::delete('/reservas/{reservation}', [ReservationController::class, 'destroy'])
        ->name('reservations.destroy');

    /* —— Preferencias perfil —— */
    Route::get(
        '/profile/preferences',
        [ProfileController::class, 'editPreferences']
    )->name('profile.preferences.edit');
    Route::patch(
        '/profile/preferences',
        [ProfileController::class, 'updatePreferences']
    )->name('profile.preferences.update');

    /* —— Favoritos —— */
    Route::post('/favoritos/{dish}', function (App\Models\Dish $dish, \Illuminate\Http\Request $request) {
        $user = Auth::user();
        $user->favorites()->toggle($dish->id);

        return redirect()->route('reservations.create', [
            'date' => $request->input('date'),
            'time' => $request->input('time'),
            'num_people' => $request->input('num_people'),
            'table_id' => $request->input('table_id')
        ]);
    })->middleware('auth')->name('favorites.toggle');
});
Route::get('/platos/{dish}', [DishController::class, 'show'])->name('dishes.show');


/* ─────────────  Panel ADMIN  ───────────── */
/***
Route::middleware(['auth','admin'])
      ->prefix('admin')
      ->group(function () {
          Route::get('/', [AdminController::class, 'index'])
               ->name('admin.dashboard');
      });
 **/
