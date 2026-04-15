<?php
use App\Http\Controllers\Controller;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CashierController;
use App\Exports\OrderExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Route;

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
    return view('welcome');
});
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/redirect', [AuthController::class, 'redirect'])->middleware('auth');
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', function () {
        return view('admin.dashboard');
    });
    Route::get('/user', [UserController::class, 'index']);
    Route::get('/user/create', [UserController::class, 'create']);
    Route::post('/user', [UserController::class, 'store']);
    Route::get('/user/{id}/edit', [UserController::class, 'edit']);
    Route::post('/user/{id}/update', [UserController::class, 'update']);
    Route::post('/user/{id}/delete', [UserController::class, 'destroy']);

    Route::get('/produk', [ProductController::class, 'index'])->name('produk.index');
    Route::get('/produk/create', [ProductController::class, 'create'])->name('produk.create');
    Route::post('/produk', [ProductController::class, 'store'])->name('produk.store');
    Route::get('/produk/{id}/edit', [ProductController::class, 'edit'])->name('produk.edit');
    Route::post('/produk/{id}/update', [ProductController::class, 'update'])->name('produk.update');
    Route::post('/produk/{id}/update-stock', [ProductController::class, 'updateStock'])->name('produk.updateStock');
    Route::post('/produk/{id}/delete', [ProductController::class, 'destroy'])->name('produk.destroy');
});
Route::middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('/petugas', function () {
        return view('petugas.dashboard');
    });
    Route::get('/kasir', [CashierController::class,'index'])->name('kasir.index');
    Route::get('/kasir/create', [CashierController::class,'create'])->name('kasir.create');
    Route::post('/kasir', [CashierController::class, 'store'])->name('kasir.store');
    Route::get('/kasir/customer', [CashierController::class, 'customer'])->name('kasir.customer');
    Route::post('/kasir/checkout', [CashierController::class, 'checkout'])->name('kasir.checkout');
    Route::get('/kasir/receipt/{id}', [CashierController::class, 'receipt'])->name('kasir.receipt');
});

Route::middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('/petugas/produk', [ProductController::class, 'indexPetugas']);
});

Route::get('/kasir/export/{id}', function ($id) {
    return Excel::download(new OrderExport($id), 'struk.xlsx');
})->name('kasir.export');