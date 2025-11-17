<?php

use Illuminate\Support\Facades\Route;

Route::get('/test-api', function () {
    return response()->json([
        'success' => true,
        'message' => 'API is working',
    ], 200);
});

Route::options('/{any}', function () {
    return response('', 200);
})->where('any', '.*');

