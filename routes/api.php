<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/usuario', function (Request $peticion) {
    return $peticion->user();
});
