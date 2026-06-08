<?php

namespace App\Http\Controllers;

use Rizkussef\LaravelCrudApi\Http\Controllers\ApiCrudController;
use App\Services\AmenityService;

class AmenityController extends ApiCrudController
{
    public function __construct(AmenityService $service)
    {
        parent::__construct($service);
    }
}
