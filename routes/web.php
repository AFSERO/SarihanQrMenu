<?php


use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\CategoryController;

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\MenuController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');



Route::get('/menu', [MenuController::class, 'categories'])->name('menu.categories');
Route::get('/menu/{category}', [MenuController::class, 'categoryItems'])->name('menu.category.items');
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.categories.index');
    })->name('dashboard');
    
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
    Route::resource('menu-items', App\Http\Controllers\Admin\MenuItemController::class);
    
    Route::post('categories/reorder', [App\Http\Controllers\Admin\CategoryController::class, 'reorder'])->name('categories.reorder');
    Route::post('menu-items/reorder', [App\Http\Controllers\Admin\MenuItemController::class, 'reorder'])->name('menu-items.reorder');
    
    Route::get('settings', [App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings');
    Route::post('settings', [App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');

    // Users (only create/store for security; list/edit could be added later)
    Route::get('users/create', [App\Http\Controllers\Admin\UserController::class, 'create'])->name('users.create');
    Route::post('users', [App\Http\Controllers\Admin\UserController::class, 'store'])->name('users.store');
});




Auth::routes(['register' => false]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
