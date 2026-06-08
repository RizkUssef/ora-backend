<?php

namespace App\Http\Controllers;

use Rizkussef\LaravelCrudApi\Http\Controllers\ApiCrudController;
use App\Services\PackageService;

class PackageController extends ApiCrudController
{
    public function __construct(PackageService $service)
    {
        parent::__construct($service);
    }
}
