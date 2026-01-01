<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\studentcontroller;
use App\Http\Controllers\usercontroller;


Route::get('/signup',[usercontroller::class,'signup']);
Route::get('/login',[usercontroller::class,'login']);

Route::get('/list',[studentcontroller::class,'list']);
Route::get('/search',[studentcontroller::class,'search']);

Route::middleware('auth:sanctum')->group(function(){
    Route::post('/add',[studentcontroller::class,'add']);
    Route::put('/update',[studentcontroller::class,'update']);
    Route::delete('/delete',[studentcontroller::class,'delete']);
});