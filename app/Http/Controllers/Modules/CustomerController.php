<?php

namespace App\Http\Controllers\Modules;

use App\Models\Customer;
use App\Http\Controllers\Core\BaseModuleController;

class CustomerController extends BaseModuleController
{
    protected $model = Customer::class;
    protected $viewPath = 'modules.customer';
}