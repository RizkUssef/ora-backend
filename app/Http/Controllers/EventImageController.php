<?php

namespace App\Http\Controllers;

use Rizkussef\LaravelCrudApi\Http\Controllers\ApiCrudController;
use App\Services\EventImageService;

class EventImageController extends ApiCrudController
{
    public function __construct(EventImageService $service)
    {
        parent::__construct($service);
    }
}
