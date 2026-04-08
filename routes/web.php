<?php 
 
use Illuminate\Support\Facades\Route; 
use App\Http\Controllers\AuthController; 
use App\Http\Controllers\AdminController; 
use App\Http\Controllers\AreaController; 
use App\Http\Controllers\KendaraanController; 
use App\Http\Controllers\PetugasController; 
use App\Http\Controllers\OwnerController; 
use App\Http\Controllers\TarifController;
use App\Http\Controllers\UserController; 
 
// Route Login 
Route::get('/', [AuthController::class, 'showLogin'])->name('login'); 
Route::post('/login', [AuthController::class, 'login']); 
Route::post('/logout', [AuthController::class, 'logout'])->name('logout'); 
 
// Route dengan Middleware Auth 
Route::middleware(['auth'])->group(function () { 
 
    // GROUP ADMIN 
    Route::middleware(['role:admin'])->group(function () { 
        Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard'); 
        Route::get('/admin/logs', [AdminController::class, 'logs'])->name('logs.index'); 
         
        // Resource Controller (Otomatis generate route index, create, store, edit, update, destroy) 
        Route::resource('/admin/users', UserController::class); 
        Route::resource('/admin/tarif', TarifController::class); 
        Route::resource('/admin/area', AreaController::class); 
        Route::resource('/admin/kendaraan', KendaraanController::class); 
    }); 
 
    // GROUP PETUGAS 
    Route::middleware(['role:petugas'])->group(function () { 
        // Dashboard Petugas (Daftar Parkir Aktif) 
        Route::get('/petugas/transaksi', [PetugasController::class, 'index'])->name('transaksi.index'); 
         
        // Kendaraan Masuk 
        Route::get('/petugas/masuk', [PetugasController::class, 'createEntry'])->name('petugas.entry'); 
        Route::post('/petugas/masuk', [PetugasController::class, 'storeEntry'])->name('petugas.store-entry'); 
 
        // Kendaraan Keluar (Checkout) 
        Route::get('/petugas/keluar/{id}', [PetugasController::class, 'checkout'])->name('petugas.checkout'); 
        Route::post('/petugas/keluar/{id}', [PetugasController::class, 'processExit'])->name('petugas.process-exit'); 
 
        // Cetak Struk 
        Route::get('/petugas/cetak/{id}', [PetugasController::class, 'printReceipt'])->name('petugas.print'); 
    }); 
 
    // GROUP OWNER 
    Route::middleware(['role:owner'])->group(function () { 
        // Dashboard Owner (Langsung ke Laporan) 
        Route::get('/owner/laporan', [OwnerController::class, 'index'])->name('owner.dashboard'); 
         
        // Route Print 
        Route::get('/owner/print', [OwnerController::class, 'print'])->name('owner.print'); 
    }); 
 
});