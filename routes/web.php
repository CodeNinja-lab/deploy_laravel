<?php

use Illuminate\Support\Facades\Route;

// 🎉 Page de célébration du déploiement !
Route::get('/', function () {
    return view('celebration');
});
