<?php

use App\Http\Controllers\MailImageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('mail-images.index');
});

Route::resource('mail-images', MailImageController::class);
