<?php

use App\Http\Controllers\Admin\BatchController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExpiryController;
use App\Http\Controllers\Admin\MedicineController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\RegistrationController;
use App\Http\Controllers\Auth\StaffAuthController;
use App\Http\Controllers\POS\CheckoutController;
use App\Http\Controllers\POS\ShiftController;
use App\Http\Controllers\POS\TerminalController;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/pos/login');
Route::get('/verify/{sale}', function (Sale $sale) {
    return response()->json([
        'invoice' => $sale->invoice_no,
        'status' => 'completed',
        'total' => number_format((float) $sale->grand_total, 2, '.', ''),
        'issued_at' => $sale->created_at->toIso8601String(),
    ]);
})->middleware('signed')->name('sales.verify');

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('admin.login');
    Route::post('/admin/login', [AdminAuthController::class, 'store'])->middleware('throttle:5,1')->name('admin.login.store');
    Route::get('/pos/login', [StaffAuthController::class, 'create'])->name('pos.login');
    Route::post('/pos/login', [StaffAuthController::class, 'store'])->middleware('throttle:5,1')->name('pos.login.store');
    Route::get('/register', [RegistrationController::class, 'create'])->name('register');
    Route::post('/register', [RegistrationController::class, 'store'])->middleware('throttle:3,1')->name('register.store');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('pos.login');
})->middleware('auth:web')->name('logout');

Route::middleware(['auth:web', 'role:Super Admin|Branch Manager', 'branch.manager.assigned'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('/medicines', [MedicineController::class, 'index'])->name('medicines.index');
    Route::post('/medicines', [MedicineController::class, 'store'])->name('medicines.store');
    Route::get('/batches', [BatchController::class, 'index'])->name('batches.index');
    Route::post('/batches', [BatchController::class, 'store'])->name('batches.store');
    Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
    Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
    Route::get('/expiry', [ExpiryController::class, 'index'])->name('expiry.index');
    Route::post('/batches/{batch}/quarantine', [ExpiryController::class, 'quarantine'])->name('batches.quarantine');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
});

Route::middleware(['auth:web', 'role:Super Admin|Branch Manager|Pharmacist|Cashier', 'active.branch'])->prefix('pos')->name('pos.')->group(function () {
    Route::get('/', TerminalController::class)->name('terminal');
    Route::get('/shifts', [ShiftController::class, 'index'])->name('shifts.index');
    Route::post('/shifts/open', [ShiftController::class, 'open'])->name('shifts.open');
    Route::post('/shifts/cash', [ShiftController::class, 'cashMovement'])->name('shifts.cash');
    Route::post('/shifts/close', [ShiftController::class, 'close'])->name('shifts.close');
    Route::get('/sales/{sale}/receipt', [CheckoutController::class, 'receipt'])->name('receipt');
});
