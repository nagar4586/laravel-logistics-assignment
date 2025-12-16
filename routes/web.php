<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeadController;

Route::get('/', function () {
      return view('landing');
});

//Route::get('/', [LeadController::class, 'create']);

// Lead routes
Route::resource('leads', LeadController::class);
