<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LeadApiController;

// API Routes for Leads CRUD
Route::apiResource('leads', LeadApiController::class);