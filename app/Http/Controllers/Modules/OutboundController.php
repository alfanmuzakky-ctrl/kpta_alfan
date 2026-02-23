<?php

namespace App\Http\Controllers\Modules;

use App\Models\Outbound;
use App\Http\Controllers\Core\BaseModuleController;

class OutboundController extends BaseModuleController
{
    protected $model = Outbound::class;
    protected $viewPath = 'modules.outbound';
}