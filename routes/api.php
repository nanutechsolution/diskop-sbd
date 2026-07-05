
<?php

use App\Http\Controllers\Api\GisController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/gis/smes', [GisController::class, 'getSmesGeoJson'])->name('api.gis.smes');
