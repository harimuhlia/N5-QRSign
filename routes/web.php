<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SkLegalitasController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Route;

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

Route::get('/verifikasi/{uuid}',[DokumenController::class,'verifikasi'])->name('verifikasi');

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dokumen/trash', [DokumenController::class, 'trash'])->name('dokumen.trash');
    Route::put('/dokumen/{id}/restore', [DokumenController::class, 'restore'])->name('dokumen.restore');
    Route::delete('/dokumen/{id}/force-delete', [DokumenController::class, 'forceDelete'])->name('dokumen.forceDelete');
    Route::resource('dokumen', DokumenController::class);
    Route::get('/dokumen/generate/{id}', [DokumenController::class,'generateBarcode'])->name('dokumen.generateBarcode');
    Route::get('/dokumen/download-png/{id}', [DokumenController::class,'downloadPng'])->name('dokumen.downloadPng');
    Route::get('/dokumen/download-jpg/{id}', [DokumenController::class,'downloadJpg'])->name('dokumen.downloadJpg');
    
    });

Route::middleware(['auth', 'verified', 'role:admin'])
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::prefix('user')->name('user.')->group(function () {

            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/create', [UserController::class, 'create'])->name('create');
            Route::post('/store', [UserController::class, 'store'])->name('store');
            Route::get('/show/{id}', [UserController::class, 'show'])->name('show');
            Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
            Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
            Route::delete('/destroy/{id}', [UserController::class, 'destroy'])->name('destroy');

            Route::get('/trash', [UserController::class, 'trash'])->name('trash');
            Route::put('/restore/{id}', [UserController::class, 'restore'])->name('restore');
            Route::delete('/force-delete/{id}', [UserController::class, 'forceDelete'])->name('forceDelete');

        });

        Route::get('/setting',[SettingController::class,'edit'])->name('setting.edit');
        Route::put('/setting',[SettingController::class,'update'])->name('setting.update');

        Route::prefix('sklegalitas')->name('sklegalitas.')->group(function () {
            Route::get('/', [SkLegalitasController::class,'index'])->name('index');
            Route::get('/create', [SkLegalitasController::class,'create'])->name('create');
            Route::post('/store', [SkLegalitasController::class,'store'])->name('store');
            Route::get('/show/{id}', [SkLegalitasController::class,'show'])->name('show');
            Route::get('/edit/{id}', [SkLegalitasController::class,'edit'])->name('edit');
            Route::put('/update/{id}', [SkLegalitasController::class,'update'])->name('update');
            Route::delete('/destroy/{id}', [SkLegalitasController::class,'destroy'])->name('destroy');
            Route::get('/trash', [SkLegalitasController::class,'trash'])->name('trash');
            Route::put('/restore/{id}', [SkLegalitasController::class,'restore'])->name('restore');
            Route::delete('/force-delete/{id}', [SkLegalitasController::class,'forceDelete'])->name('forceDelete');
        });
        
    });

Route::middleware(['auth', 'verified', 'role:user'])
    ->group(function () {

        Route::get('/user/dashboard', [UserDashboardController::class, 'index'])
            ->name('user.dashboard');

    });

require __DIR__.'/auth.php';
