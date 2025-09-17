<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/webhook/bni', function (Request $request) {
    dd($request->all());
    return 'Hello World';
});