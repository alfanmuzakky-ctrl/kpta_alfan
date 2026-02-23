<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Route;

class ModuleController extends Controller
{
    public function load($name)
    {
        return app("App\Http\Controllers\Modules\\".ucfirst($name)."Controller")->list();
    }
}
