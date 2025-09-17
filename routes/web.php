<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;

Route::get('/', function () {  
    HTTP::POST('https://apibeta.bni-ecollection.com/', [
        'prefix' => '988',
        'client_id' => '22408',
        'password' => 'password',
    ]);
});
