<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toISOString(),
        'service' => 'Laravel Application',
        'version' => app()->version(),
        'environment' => app()->environment(),
        'user' => 'zedan 3amk'
    ]); 
});
