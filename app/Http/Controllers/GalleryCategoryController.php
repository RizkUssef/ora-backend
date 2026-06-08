<?php

namespace App\Http\Controllers;

use Rizkussef\LaravelCrudApi\Http\Controllers\ApiCrudController;
use App\Services\GalleryCategoryService;

class GalleryCategoryController extends ApiCrudController
{
    public function __construct(GalleryCategoryService $service)
    {
        parent::__construct($service);
    }
}
