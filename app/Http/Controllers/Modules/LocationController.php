<?php

namespace App\Http\Controllers\Modules;

use App\Models\Location;
use App\Http\Controllers\Core\BaseModuleController;

class LocationController extends BaseModuleController
{
    protected $model = Location::class;
    protected $viewPath = 'modules.location';
}