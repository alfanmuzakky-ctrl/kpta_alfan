<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;

class BaseModuleController extends Controller
{
    protected $model;
    protected $viewPath;

    public function list()
    {
        $rows = $this->model::latest()->get();
        return view($this->viewPath.'.list',compact('rows'));
    }

    public function show($id)
    {
        $data = $this->model::findOrFail($id);
        return view($this->viewPath.'.detail',compact('data'));
    }
}