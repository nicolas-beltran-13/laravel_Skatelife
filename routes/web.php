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

Route::get('/home', function () {
    if (!session()->has('usuario')) {
        return redirect()->route('login');
    }
    $usuario = session('usuario');
    return view('dashboard', compact('usuario'));
})->name('home');
use App\Models\Producto;
use App\Http\Controllers\CartController;

// Tienda y productos
Route::get('/shop', function () {
    $productos = Producto::all();
    $ultimosProductos = \App\Models\Producto::orderBy('created_at', 'desc')->take(5)->get();
    return view('shop', compact('productos', 'ultimosProductos'));
})->name('shop');

Route::get('/detail', function () {
    return view('detail');
})->name('detail');

Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::get('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/checkout', function () {
    return view('checkout');
})->name('checkout');

use App\Http\Controllers\OrderController;
use App\Http\Controllers\ContactController;

// Contacto
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Checkout order
Route::post('/checkout', [OrderController::class, 'store'])->name('checkout.store');

// Admin dashboard
Route::get('/admin-dashboard', function () {
    $ultimosProductos = \App\Models\Producto::orderBy('created_at', 'desc')->take(5)->get();
    $productosMayorCantidad = \App\Models\Producto::orderBy('cantidad', 'desc')->take(5)->get();
    return view('admin_dashboard', compact('ultimosProductos', 'productosMayorCantidad'));
})->name('admin.dashboard');

// Admin products
use App\Http\Controllers\ProductController;
Route::get('/admin/products/create', [ProductController::class, 'create'])->name('admin.products.create');
Route::post('/admin/products', [ProductController::class, 'store'])->name('admin.products.store');

// Admin inventory
use App\Http\Controllers\InventarioController;
Route::get('/admin/inventario/create', [InventarioController::class, 'create'])->name('admin.inventario.create');
Route::post('/admin/inventario', [InventarioController::class, 'store'])->name('admin.inventario.store');

// Admin categoria
use App\Http\Controllers\CategoriaController;
Route::get('/admin/categoria/create', [CategoriaController::class, 'create'])->name('admin.categoria.create');
Route::post('/admin/categoria', [CategoriaController::class, 'store'])->name('admin.categoria.store');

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

# require __DIR__.'/auth.php'; // Comentado para evitar conflicto con autenticación personalizada
