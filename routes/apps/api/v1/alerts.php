<?php

declare(strict_types=1);

use App\Domains\Alerts\Http\Controllers\AlertController;
use Illuminate\Support\Facades\Route;

Route::apiResource('alerts', AlertController::class);
