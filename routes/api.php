<?php

use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\PostAPIController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix('v1')->group(function () {
    Route::apiResource("categories", CategoryController::class);
//    Route::apiResource("post_apis", PostAPIController::class);
    Route::apiResource("post_a_p_i_s", PostAPIController::class);
});



