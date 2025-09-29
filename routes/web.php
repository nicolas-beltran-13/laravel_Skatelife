<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Ruta principal
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Rutas de autenticación
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Ruta protegida de ejemplo
Route::get('/dashboard', function () {
    if (!session()->has('usuario')) {
        return redirect()->route('login');
    }
    $usuario = session('usuario');
    return view('dashboard', compact('usuario'));
})->name('dashboard');
// Tienda y productos
Route::get('/shop', function () {
    return view('shop');
})->name('shop');

Route::get('/detail', function () {
    return view('detail');
})->name('detail');

Route::get('/cart', function () {
    return view('cart');
})->name('cart');

Route::get('/checkout', function () {
    return view('checkout');
})->name('checkout');

// Contacto
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Admin dashboard
Route::get('/admin-dashboard', function () {
    return view('admin_dashboard');
})->name('admin.dashboard');

// 404
Route::get('/404', function () {
    return view('404');
})->name('404');

// Navbar y footer (si usas componentes)
Route::get('/navbar', function () {
    return view('navbar');
})->name('navbar');

Route::get('/footer', function () {
    return view('footer');
})->name('footer');

// Rutas para los archivos pro1 a pro8
Route::get('/pro1', function () {
    return view('productos.pro1');
})->name('pro1');

Route::get('/pro2', function () {
    return view('productos.pro2');
})->name('pro2');

Route::get('/pro3', function () {
    return view('productos.pro3');
})->name('pro3');

Route::get('/pro4', function () {
    return view('productos.pro4');
})->name('pro4');

Route::get('/pro5', function () {
    return view('productos.pro5');
})->name('pro5');

Route::get('/pro6', function () {
    return view('productos.pro6');
})->name('pro6');

Route::get('/pro7', function () {
    return view('productos.pro7');
})->name('pro7');

Route::get('/pro8', function () {
    return view('productos.pro8');
})->name('pro8');

require __DIR__.'/auth.php';