<?php

namespace App\Http\Controllers\Modules;

use App\Models\Supplier;
use App\Http\Controllers\Core\BaseModuleController;

class SupplierController extends BaseModuleController
{
    protected $model = Supplier::class;
    protected $viewPath = 'modules.supplier';
}