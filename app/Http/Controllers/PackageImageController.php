<?php

namespace App\Http\Controllers;

use Rizkussef\LaravelCrudApi\Http\Controllers\ApiCrudController;
use App\Services\PackageImageService;

class PackageImageController extends ApiCrudController
{
    public function __construct(PackageImageService $service)
    {
        parent::__construct($service);
    }
}
