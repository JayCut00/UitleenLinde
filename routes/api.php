<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ToolController;
use App\Models\Category;
use App\Models\Tool;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/tools', function () {
    return Tool::with('category')->orderBy('name')->get();
});
Route::get('/tools/{tool}', function (Tool $tool) {
    return $tool->load('category');
});
Route::get('/tools/{tool}/accessories', function (Tool $tool) {
    return $tool->accessories()->orderBy('name')->get(['id', 'name', 'quantity']);
});
Route::middleware(['auth', 'can:gereedschap-beheren'])->group(function () {

    Route::post('/tools', [ToolController::class, 'store'])->middleware('auth');
    Route::put('/tools/{tool}', [ToolController::class, 'update'])->middleware('auth');
    Route::delete('/tools/{tool}', [ToolController::class, 'destroy'])->middleware('auth');
    Route::post('/tools/{tool}/restore', [ToolController::class, 'restore'])->middleware('auth')->withTrashed();
    Route::get('/categories', function () {
        return Category::orderBy('name')->get(['id', 'name']);
    });
});

Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth');
Route::put('/wachtwoord', [PasswordController::class, 'update'])->middleware(['auth', 'throttle:6,1']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth');
