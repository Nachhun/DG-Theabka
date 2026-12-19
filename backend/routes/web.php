<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'name' => 'DG Invitation API',
        'version' => '2.0',
        'health' => url('/api/health'),
    ]);
});
