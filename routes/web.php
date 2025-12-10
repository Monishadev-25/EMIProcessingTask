<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\LoanController;
use App\Http\Controllers\Admin\EmiController;

Route::middleware('guest.admin')->group(function () {
    Route::get('/', [LoginController::class,'showLogin'])->name('admin.login');
    Route::post('/admin/login', [LoginController::class,'login'])->name('admin.login.post');
});
Route::get('/admin/logout', [LoginController::class,'logout'])->name('admin.logout');

Route::prefix('admin')->middleware(['admin.auth','prevent-back-history'])->group(function(){
    Route::get('/dashboard', function(){ return redirect()->route('admin.loans'); })->name('admin.dashboard');
    Route::get('loans', [LoanController::class,'index'])->name('admin.loans');
    Route::get('loan/create', [LoanController::class,'create'])->name('admin.loan.create');
    Route::post('loan/store', [LoanController::class,'store'])->name('admin.loan.store');

    Route::get('emi/process', [EmiController::class,'index'])->name('admin.emi.index');
    Route::post('emi/process', [EmiController::class,'process'])->name('admin.emi.process');
});
