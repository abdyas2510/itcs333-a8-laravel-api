<?php

use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

// ITCS333 A8: GET/POST /api/items and GET/PUT/DELETE /api/items/{id}
Route::apiResource('items', ItemController::class);
