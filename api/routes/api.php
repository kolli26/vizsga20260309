<?php

use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\InvoiceDetailController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::resource('/invoices', InvoiceController::class);

Route::resource('/invoice-details', InvoiceDetailController::class);
