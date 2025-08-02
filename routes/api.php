<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/getdata', function () {
    return response()->json([
        'status' => 'ok',
        'data' => 'Ini data dari server lokal (192.168.1.1)'
    ]);
});


Route::group(['namespace' => 'App\\Http\\Controllers\\API'], function () {
	Route::group(['prefix' => 'brake'], function () {
            Route::get('/', 'BrakeController@index');
        });
	Route::group(['prefix' => 'result'], function () {
            Route::get('/', 'ResultController@index');
        });
    Route::group(['prefix' => 'vehicle'], function () {
            Route::post('/', 'VehicleController@store');
        });
    Route::group(['prefix' => 'sideslip'], function () {
            Route::post('/', 'SideslipController@store');
            Route::get('/', 'SideslipController@index');
        });
});