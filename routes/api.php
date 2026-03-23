<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\studenController;

Route::get('/students', [studenController::class,'index']);

Route::get('/students/{id}', [studenController::class, 'show']);    

Route::post('/students',[studenController::class, 'store']);

Route::put('/students/{id}',[studenController::class, 'update']);

Route::patch('/students/{id}',[studenController::class, 'updatePartial']);

Route::delete('/students/{id}',[studenController::class,'destroy']);




