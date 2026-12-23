<?php

use App\Models\Tool;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/tools', function () {
    return Tool::with('category')->orderBy('name')->get();
});
Route::get('/tools/{tool}', function (Tool $tool) {
    return $tool->load('category');
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
