<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', fn () => redirect()->route('admin.dashboard'));

/*
| Fallback for uploaded photos: works even if "php artisan storage:link" was never run.
| When the public/storage link exists, the web server serves the files itself and this route is not reached.
*/
Route::get('/storage/{path}', function (string $path) {
    abort_if(str_contains($path, '..'), 404);

    $disk = Storage::disk('public');
    abort_unless($disk->exists($path), 404);

    return $disk->response($path);
})->where('path', '.*');

require __DIR__.'/admin.php';
