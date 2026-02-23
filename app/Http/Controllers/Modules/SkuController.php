<?php

namespace App\Http\Controllers\Modules;

use App\Models\Sku;
use App\Http\Controllers\Core\BaseModuleController;

class SkuController extends BaseModuleController
{
    protected $model = Sku::class;
    protected $viewPath = 'modules.sku';
}