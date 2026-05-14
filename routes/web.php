<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\BikeSaleController;
use App\Http\Controllers\OnlineTransferController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // These resources will be restricted by the 'role:admin' middleware 
    // where staff can only index/create/store
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('income', IncomeController::class);
        Route::resource('expense', ExpenseController::class);
        Route::resource('bike-sale', BikeSaleController::class);
        Route::resource('online-transfer', OnlineTransferController::class);
        Route::resource('loan', LoanController::class);
        Route::resource('employee', EmployeeController::class);
        Route::resource('salary', SalaryController::class);
        Route::patch('online-transfer/{online_transfer}/complete', [OnlineTransferController::class, 'complete'])->name('online-transfer.complete');
        Route::patch('loan/{loan}/pay-full', [LoanController::class, 'payFull'])->name('loan.pay-full');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    });
});

// Auth Routes
Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
