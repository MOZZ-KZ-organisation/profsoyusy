<?php

use App\Http\Controllers\SurveyAdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::group(['prefix' => 'admin'], function () {
    Voyager::routes();
});

Route::resource('surveys', SurveyAdminController::class);

Route::get('/test-chat', function () {
    return view('test-chat');
});