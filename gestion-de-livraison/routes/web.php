<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ColierController;
use App\Http\Controllers\FactureController ;
use App\Http\Controllers\livraisonController;
use App\Http\Controllers\MoynTranspController;
use App\Http\Controllers\PoidsTarifController;
use App\Http\Controllers\StatutColierController;
use App\Http\Controllers\UserController;
use App\Models\colier;
use App\Models\facture;
use App\Models\livraison;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoleController;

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
    return view('welcome');
});

Route::get('factures/{facture}/pdf', [FactureController::class, 'generatePdf'])
    ->name('factures.pdf')
    ->middleware('permission:facture-show');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
 Route::resource('users', UserController::class);
 Route::resource('roles', RoleController::class);

Route::resource('users',UserController::class);

Route::resource('clients',ClientController::class);

Route::resource('coliers',colierController::class);

Route::resource('factures',FactureController::class);

Route::resource('livraisons',livraisonController::class);

Route::resource('poids_tarifs', PoidsTarifController::class);

Route::resource('stat_coliers',StatutColierController::class);

Route::resource('moyn_transps',MoynTranspController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


   Route::get('/profile/view', [ProfileController::class, 'show'])->name('profile.show');
});



require __DIR__.'/auth.php';
