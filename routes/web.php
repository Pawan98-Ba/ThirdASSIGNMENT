<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('user.places');
});



Route::get('/login', function () {
    return view('credentials.login');
});



use App\Http\Controllers\PlaceController;

Route::get('/', [PlaceController::class, 'index']);
Route::get('/place/{id}', [PlaceController::class, 'show']);
Route::get('/add-place', [PlaceController::class, 'create'])->name('add-place');
Route::post('/add-place', [PlaceController::class, 'store']);
Route::get('/edit-place/{id}', [PlaceController::class, 'edit'])->name('edit-place');
Route::post('/update-place/{id}', [PlaceController::class, 'update']);
Route::delete('/delete-place/{id}', [PlaceController::class, 'destroy'])->name('delete-place');


// dashboard

use App\Http\Controllers\DashboardController;
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dash');
Route::get('/home', [DashboardController::class, 'home'])->name('home');

Route::get('/recommend', [DashboardController::class, 'recommed'])->name('recommend');

Route::get('/view/{id}', [DashboardController::class, 'visit'])->name('view');



use App\Http\Controllers\UserController;
Route::get('/index', [UserController::class, 'index'])->name('user');
Route::get('/about', [UserController::class, 'about'])->name('about');
Route::get('/recommendation', [UserController::class, 'recommendation'])->name('recommendation');
Route::post('/add-recommendation', [UserController::class, 'store']);
Route::get('/detils/{id}', [UserController::class, 'visit'])->name('details');










