<?php

use Illuminate\Support\Facades\Route;

Route::get('/orders/{folder}/{filename}', function ($folder, $filename) {

    $path = "orders/{$folder}/{$filename}";

    if (!Storage::disk('public')->exists($path)) {
        abort(404);
    }

    $file = Storage::disk('public')->get($path);
    $type = Storage::disk('public')->mimeType($path);

    return Response::make($file, 200)->header("Content-Type", $type);
})->where('folder', 'delivered|picked|notes')
    ->where('filename', '.*')
    ->middleware('auth.either');