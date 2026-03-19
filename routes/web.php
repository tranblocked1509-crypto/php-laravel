<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SanPhamController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('sanpham.index');
});

Route::get('/san-pham', [SanPhamController::class, 'index'])->name('sanpham.index');
Route::post('/san-pham', [SanPhamController::class, 'store'])->name('sanpham.store');
Route::put('/san-pham/{product}', [SanPhamController::class, 'update'])->name('sanpham.update');
Route::delete('/san-pham/{product}', [SanPhamController::class, 'destroy'])->name('sanpham.destroy');
