<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'name' => 'Tradeasia Product API',
        'version' => '1.0.0',
        'documentation' => '/api/v1'
    ]);
});
