<?php

use App\Http\Controllers\GameController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/',['uses' => '\App\Http\Controllers\GameController@game_list']); 






Route::get('/dashboard',['uses' => '\App\Http\Controllers\GameController@game_list'], function () {
    return view('dashboard');
})->name('dashboard');

Route::post('/dashboard', ['uses' => '\App\Http\Controllers\GameController@searchGame']);



//Route::get('/cart',['uses' => '\App\Http\Controllers\CartController@cart_list'], function () {
    //return view('cart');
//})->middleware(['auth', 'verified'])->name('cart');

Route::get('/cart', [\App\Http\Controllers\CartController::class, 'cart_list'])
    ->middleware(['auth', 'verified'])
    ->name('cart');

Route::post('/cart', [\App\Http\Controllers\CartController::class, 'addGameToCart'])
    ->middleware(['auth', 'verified'])
    ->name('cart');

Route::post('/cart/delete', [\App\Http\Controllers\CartController::class, 'deleteFromCart'])
    ->middleware(['auth', 'verified'])
    ->name('deleteCart');

Route::get('/inventory', [\App\Http\Controllers\InventoryController::class, 'getInventoryGames'])
    ->middleware(['auth', 'verified'])
    ->name('inventory');

Route::post('/inventory/delete', [\App\Http\Controllers\InventoryController::class, 'deleteFromInventory'])
    ->middleware(['auth', 'verified'])
    ->name('deleteInventory');

Route::post('/inventory/add', [\App\Http\Controllers\InventoryController::class, 'addToIn'])
    ->middleware(['auth', 'verified'])
    ->name('addToInventory');


Route::get('/manage', [\App\Http\Controllers\UserController::class, 'manage'])
    ->middleware(['auth', 'verified'])
    ->name('manage');

Route::post('/manage/addGame', [\App\Http\Controllers\UserController::class, 'manageAdd'])
    ->middleware(['auth', 'verified'])
    ->name('manageAddGame');

Route::post('manage/deleteGame', [\App\Http\Controllers\UserController::class, 'manageDelete'])
    ->middleware(['auth', 'verified'])
    ->name('manageDeleteGame');

Route::get('/history', ['uses' => '\App\Http\Controllers\HistoryController@historyList'])
    ->middleware(['auth', 'verified'])
    ->name('history');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


require __DIR__.'/auth.php';
