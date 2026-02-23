<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ModuleController;

Route::get('/module/{name}',[ModuleController::class,'load']);
Route::get('/{module}/{id}', function($module,$id){

    $controller = app("App\Http\Controllers\Modules\\".ucfirst($module)."Controller");
    return $controller->show($id);

});
Route::get('/', function () {
    return view('layouts.app');
});
