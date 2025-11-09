<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\HomePage;
use App\Livewire\ManufacturersPage;
use App\Livewire\DistributorsPage;
use App\Livewire\ProductsPage;
use App\Livewire\OffersPage;
use App\Livewire\ProductDetailPage;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/', HomePage::class)->name('home');
    Route::get('/manufacturers', ManufacturersPage::class)->name('manufacturers');
    Route::get('/distributors', DistributorsPage::class)->name('distributors');
    Route::get('/products', ProductsPage::class)->name('products');
    Route::get('/offers', OffersPage::class)->name('offers');
    Route::get('/product/{product}', ProductDetailPage::class)->name('product.detail');
});

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
