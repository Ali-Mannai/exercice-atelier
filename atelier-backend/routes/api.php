<?php

use App\Http\Controllers\AtelierController;
use App\Http\Controllers\FormateurController;
use App\Http\Controllers\InscriptionController;


Route::apiResource('formateurs', FormateurController::class);
Route::apiResource('ateliers', AtelierController::class);
Route::apiResource('inscriptions', InscriptionController::class);
