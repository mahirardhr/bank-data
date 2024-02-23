<?php

use App\Http\Controllers\Authentication\AuthenticationController;
use App\Http\Controllers\HighlightKinerjaController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\ManajemenMenuController;
use App\Http\Controllers\SubMenuController;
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


Route::prefix('submenu')->group(function () {
    Route::get('{submenu}/get-submenu-file', [SubMenuController::class, 'getSubMenuFile'])->name('submenu.get-submenu-file');
    Route::get('{submenu}/get-submenu-image', [SubMenuController::class, 'getSubMenuImage'])->name('submenu.get-submenu-image');
});
Route::middleware('auth')->group(function () {
    Route::middleware('admin')->group(function () {
        Route::get('dashboard', fn () => view('index'))->name('dashboard');
        Route::prefix('manajemen-menu')->group(function () {
            Route::get('/', [ManajemenMenuController::class, 'index'])->name('manajemen-menu.index');
            Route::post('/', [ManajemenMenuController::class, 'store'])->name('manajemen-menu.store');
            Route::get('{menu}/show', [ManajemenMenuController::class, 'show'])->name('manajemen-menu.show');
            Route::delete('{menu}/destroy', [ManajemenMenuController::class, 'destroy'])->name('manajemen-menu.destroy');
            Route::put('{menu}/enable', [ManajemenMenuController::class, 'enableMenu'])->name('manajemen-menu.enable-menu');
            Route::put('{menu}/disbale', [ManajemenMenuController::class, 'disableMenu'])->name('manajemen-menu.disable-menu');
            Route::get('{menu}/get-image', [ManajemenMenuController::class, 'getImageMenu'])->name('manajemen-menu.get-image');
            Route::post('add-submenu/{menu}/store', [ManajemenMenuController::class, 'storeSubMenu'])->name('manajemen-menu.store-sub-menu');
        });

        // Route::prefix('submenu')->group(function () {
        //     Route::get('{submenu}/get-submenu-file', [SubMenuController::class, 'getSubMenuFile'])->name('submenu.get-submenu-file');
        //     Route::get('{submenu}/get-submenu-image', [SubMenuController::class, 'getSubMenuImage'])->name('submenu.get-submenu-image');
        // });
    });


    Route::get('/', [LandingPageController::class, 'index'])->name('home');
    Route::post('logout', [AuthenticationController::class, 'logout'])->name('auth.logout');


    // Menu Highlight Kinerja
    Route::prefix('highlight-kinerja')->controller(HighlightKinerjaController::class)->group(function () {
        Route::get('', 'index')->name('highlight-kinerja.index');
    });

});


Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticationController::class, 'index'])->name('login');
    Route::post('login', [AuthenticationController::class, 'login'])->name('auth.login');
});

