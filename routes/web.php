<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/admin');
});

Route::get('/custom-simple-page', \App\Filament\Pages\CustomSimplePage::class);
