<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::view('/', 'welcome')->name("home");

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Volt::route('/settings/profile', 'settings.profile')->name('settings.profile');    

//Supply Management Routes
Volt::route('/suppliers', 'suppliers.index')->name('suppliers');
Volt::route('/suppliers/create', 'suppliers.create-suppliers')->name('suppliers.create');
Volt::route('/suppliers/{supplier}/edit', 'suppliers.edit-suppliers')->name('suppliers.edit');

//Product Management Routes
Volt::route('/products', 'products.index')->name('products');
Volt::route('/products/create', 'products.create-products')->name('products.create');
Volt::route('/products/{product}/edit', 'products.edit-products')->name('products.edit');

//Purchase Management Routes
Volt::route('/purchase', 'purchase.index')->name('purchase.index');
Volt::route('/purchase/create', 'purchase.create')->name('purchase.create');
Volt::route('/purchase/{purchaseOrder}/edit', 'purchase.edit')->name('purchase.edit');

//Volt::route('login', 'auth.login')->name('login');
require __DIR__.'/auth.php';
