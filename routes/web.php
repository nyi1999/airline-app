<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PassengerController;
use App\Http\Controllers\FlightMasterController;
use App\Http\Controllers\AircraftController;
use App\Http\Controllers\FlighttransactionController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('/passengers',PassengerController::class);

Route::resource('/flightmasters',FlightMasterController::class);

Route::resource('/aircrafts',AircraftController::class);

Route::resource('/flighttransactions',FlighttransactionController::class);



