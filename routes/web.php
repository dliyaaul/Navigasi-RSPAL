<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;

Route::get('/', [HomeController::class, 'index'])->name('home');


/*
|--------------------------------------------------------------------------
| Route Autentikasi (Login, Register, Logout, dll.)
|--------------------------------------------------------------------------
| Route ini disediakan oleh Laravel Breeze. Jika Anda menggunakan Breeze,
| route ini sudah terdaftar secara otomatis.
| Jika tidak, Anda bisa menambahkannya secara manual dengan:
| Auth::routes();
*/

/*
|--------------------------------------------------------------------------
| Route untuk Admin Panel (Memerlukan Login)
|--------------------------------------------------------------------------
| Semua route di dalam group ini akan memiliki prefix '/admin' dan nama
| route 'admin.'. Mereka juga dilindungi oleh middleware 'auth' yang
| memastikan hanya pengguna yang sudah login yang bisa mengaksesnya.
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    /*
    |--------------------------------------------------------------
    | Dashboard Admin
    |--------------------------------------------------------------
    | URL: /admin/dashboard
    | Route Name: admin.dashboard
    */
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    /*
    |--------------------------------------------------------------
    | Resource Routes untuk Kategori
    |--------------------------------------------------------------
    | Menggunakan Route::resource() akan otomatis membuat 7 route:
    | GET         /admin/categories           -> index   (admin.categories.index)
    | GET         /admin/categories/create    -> create  (admin.categories.create)
    | POST        /admin/categories           -> store   (admin.categories.store)
    | GET         /admin/categories/{category} -> show    (admin.categories.show)
    | GET         /admin/categories/{category}/edit -> edit (admin.categories.edit)
    | PUT/PATCH   /admin/categories/{category} -> update  (admin.categories.update)
    | DELETE      /admin/categories/{category} -> destroy (admin.categories.destroy)
    */
    Route::resource('categories', CategoryController::class);

    /*
    |--------------------------------------------------------------
    | Resource Routes untuk Ruangan
    |--------------------------------------------------------------
    | Sama seperti kategori, ini akan membuat 7 route untuk manajemen ruangan.
    */
    Route::resource('rooms', RoomController::class);
});


/*
|--------------------------------------------------------------------------
| Konfigurasi Tambahan (Opsional)
|--------------------------------------------------------------------------
|--------------------------------------------------------------------------
| Jika Anda ingin pengguna langsung diarahkan ke dashboard admin setelah login,
| buka file app/Http/Controllers/Auth/AuthenticatedSessionController.php
| dan cari method 'store'. Ubah baris redirect-nya:
|
| return redirect()->intended(RouteServiceProvider::HOME);
|
| Menjadi:
|
| return redirect()->intended(route('admin.dashboard'));
|
| Atau, Anda bisa mengubah nilai RouteServiceProvider::HOME di
| file app/Providers/RouteServiceProvider.php
*/
require __DIR__ . '/auth.php';
