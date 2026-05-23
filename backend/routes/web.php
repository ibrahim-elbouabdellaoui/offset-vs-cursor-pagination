<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;

Route::get('api/users-offset',[UserController::class,'usersOffset']) ;

Route::get('api/users-cursor/next',[UserController::class,'usersNextCursor']) ;
Route::get('api/users-cursor/prev',[UserController::class,'usersPrevCursor']) ;
