<?php

use App\Livewire\Customer\CreateCustomer;
use App\Livewire\Customer\EditCustomers;
use App\Livewire\Customer\ListCustomers;
use App\Livewire\Items\CreateInventory;
use App\Livewire\Items\CreateItem;
use App\Livewire\Items\EditInventory;
use App\Livewire\Items\EditItem;
use App\Livewire\Items\ListInventories;
use App\Livewire\Items\ListItems;
use App\Livewire\Management\CreatePaymentMethod;
use App\Livewire\Management\CreateUser;
use App\Livewire\Management\EditPaymentMethod;
use App\Livewire\Management\EditUser;
use App\Livewire\Management\ListPaymentMethods;
use App\Livewire\Management\ListUsers;
use App\Livewire\Sales\EditSale;
use App\Livewire\Sales\ListSales;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});

Route::middleware(['auth'])->group(function () {
// User
 Route::get('/manage-users', ListUsers::class)->name('users.index');
 Route::get('/create-user', CreateUser::class)->name('user.create');
 Route::get('/edit-user/{record}', EditUser::class)->name('user.update');
//  Items
 Route::get('/manage-items', ListItems::class)->name('items.index');
 Route::get('/create-item', CreateItem::class)->name('items.create');
 Route::get('/edit-item/{record}', EditItem::class)->name('item.update');
//  Inventories
 Route::get('/manage-inventories', ListInventories::class)->name('inventories.index');
 Route::get('/create-inventory', CreateInventory::class)->name('inventory.create');
 Route::get('/edit-inventory/{record}', EditInventory::class)->name('inventory.update');
//  Sales
 Route::get('/manage-sales', ListSales::class)->name('sales.index');
 Route::get('/edit-sale/{record}', EditSale::class)->name('sale.update');
//  Customers
 Route::get('/manage-customers', ListCustomers::class)->name('customers.index');
 Route::get('/create-customer', CreateCustomer::class)->name('customer.create');
 Route::get('/edit-customer/{record}', EditCustomers::class)->name('customer.update');
//  Payment Methods
 Route::get('/create-payment-method', CreatePaymentMethod::class)->name('payment-method.create');
 Route::get('/manage-payment-methods', ListPaymentMethods::class)->name('payment-method.index');
 Route::get('/edit-payment-method/{record}', EditPaymentMethod::class)->name('payment-method.update');
});

require __DIR__.'/auth.php';
