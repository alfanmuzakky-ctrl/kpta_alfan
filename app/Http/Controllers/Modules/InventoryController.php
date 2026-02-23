<?php

namespace App\Http\Controllers\Modules;

use App\Models\Inventory;
use App\Http\Controllers\Core\BaseModuleController;

class InventoryController extends BaseModuleController
{
    protected $model = Inventory::class;
    protected $viewPath = 'modules.inventory';
}