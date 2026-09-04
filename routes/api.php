<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\ServiceRequestController;
use App\Http\Controllers\api\AdminController;


/*
|--------------------------------------------------------------------------
| Rutas módulo operaciones/service-request/
|--------------------------------------------------------------------------
*/
Route::post('/operaciones/service-request/modify-status/{code}', [ServiceRequestController::class, 'modifyStatus']);
Route::post('/operaciones/service-request/result/{code}', [ServiceRequestController::class, 'modifyResult']);
Route::post('/operaciones/service-request/ai-response/{code}', [ServiceRequestController::class, 'aiResponse']);
Route::post('/operaciones/service-request/users', [AdminController::class, 'createUsers']);
