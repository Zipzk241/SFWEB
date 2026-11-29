<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomTypeController;
use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test', [TestController::class, 'test']);

Route::resource('products', ProductController::class);

// Лаб. 3 — система бронювання готелів
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

$resources = [
    'room-types' => RoomTypeController::class,
    'rooms' => RoomController::class,
    'clients' => ClientController::class,
    'bookings' => BookingController::class,
    'payments' => PaymentController::class,
];

foreach ($resources as $name => $controller) {
    Route::middleware('jwt:manager,admin')->resource($name, $controller)->only(['create', 'store', 'edit', 'update']);
    Route::middleware('jwt')->resource($name, $controller)->only(['index', 'show']);
    Route::middleware('jwt:admin')->resource($name, $controller)->only('destroy');
}
