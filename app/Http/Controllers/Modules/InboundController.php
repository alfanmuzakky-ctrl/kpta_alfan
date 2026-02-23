<?php

namespace App\Http\Controllers\Modules;

use App\Models\Inbound;
use App\Http\Controllers\Core\BaseModuleController;

class InboundController extends BaseModuleController
{
    protected $model = Inbound::class;
    protected $viewPath = 'modules.inbound';
}