<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/login',  function (Request $request) {
    return $request->user();
});
Route::get('/register',  function (Request $request) {
    return $request->user();
});
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user',  function (Request $request) {
        return $request->user();
    });
});
