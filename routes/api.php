<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\QuotationController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route::post('/quotation', function () {
//     dd('API HITttttt');
// });

Route::middleware('jwt')->group(function () {
    Route::post('/quotation', [QuotationController::class, 'store']);
});
