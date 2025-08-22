<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\LoanController;

Route::get('/', function () {
    return view('welcome');
});

Route::resources([
    'books' => BookController::class,
    'members' => MemberController::class,
    'loans' => LoanController::class,
]);

Route::post('loans/{loan}/return', [LoanController::class, 'returnBook'])->name('loans.return');
