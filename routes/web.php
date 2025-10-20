<?php
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard'); // Sin middleware auth

Route::prefix('businesses')->group(function () {
    Route::get('/', function () {
        return view('businesses.index');
    })->name('businesses.index');
    Route::get('/create', function () {
        return view('businesses.create');
    })->name('businesses.create');
    Route::get('/{id}', function ($id) {
        return view('businesses.show', ['id' => $id]);
    })->name('businesses.show');
});

Route::prefix('products')->group(function () {
    Route::get('/', function () {
        return view('products.index');
    })->name('products.index');
    Route::get('/create', function () {
        return view('products.create');
    })->name('products.create');
    Route::get('/{id}', function ($id) {
        return view('products.show', ['id' => $id]);
    })->name('products.show');
});

Route::get('/products/{id}', function ($id) {
    return view('products.show', ['id' => $id]);
})->name('products.show');

Route::get('/products/create', function () {
    return view('products.create');
})->name('products.create');

Route::get('/subscription', function () {
    return view('subscription');
})->name('subscription');

Route::get('/businesses', function () {
    return view('businesses.index');
})->name('businesses.index');

// Ruta para mostrar negocios públicos
Route::get('/business/{id}', function ($id) {
    return view('businesses.public_business', ['id' => $id]);
})->name('public.business.show');

// Rutas de búsqueda pública
Route::get('/search/businesses', function () {
    return view('search.businesses');
})->name('search.businesses');

Route::get('/search/products', function () {
    return view('search.products');
})->name('search.products');

// Rutas para mostrar negocios y productos
Route::get('/businesses/{id}', function ($id) {
    return view('businesses.show', ['id' => $id]);
})->name('businesses.show');

Route::get('/products/{id}', function ($id) {
    return view('products.show', ['id' => $id]);
})->name('products.show');









