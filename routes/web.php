<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Models\Employee;
use App\Models\Inventory;

Route::get('/', function () {
    return view('auth');
});

Route::get('register', function () {
    return view('register');
})->name('register');

Route::post('/login', [LoginController::class , 'login'])->name('log');

Route::get('/dashboard', function () {

    $employees = Employee::count();
    $items = Inventory::count();
    return view('index', compact('employees', 'items')); 
})->name('dashboard');

Route::get('/logout', function () {
    return redirect('/'); 
})->name('logout');

Route::controller(DashboardController::class)->group(function () {
    Route::get('/inventory', 'inventory')->name('inventory');
    Route::get('/employees', 'employee')->name('employee');
    Route::get('/reports', 'reports')->name('reports');
    Route::get('/settings', 'settings')->name('settings');
    Route::post('/employees', 'storeEmployee')->name('store.employee');
    Route::put('/employees/{id}', 'editEmployee')->name('edit.employee');
    Route::delete('/employees/{id}', 'deleteEmployee')->name('delete.employee');
});

Route::controller(App\Http\Controllers\SocialAuthController::class)->group(function () {
    Route::get('auth/{provider}', 'redirect')->name('social.redirect');
    Route::get('auth/{provider}/callback', 'callback')->name('social.callback');
});


Route::controller(App\Http\Controllers\InventoryController::class)->group(function () {
    Route::post('/inventory', 'store')->name('store.inventory');
});