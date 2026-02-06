<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SertifikatController;

Route::get('/sertifikat/chart', [SertifikatController::class, 'chart']);

