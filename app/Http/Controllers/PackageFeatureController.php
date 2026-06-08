<?php

namespace App\Http\Controllers;

use Rizkussef\LaravelCrudApi\Http\Controllers\ApiCrudController;
use App\Services\PackageFeatureService;

class PackageFeatureController extends ApiCrudController
{
    public function __construct(PackageFeatureService $service)
    {
        parent::__construct($service);
    }
}
