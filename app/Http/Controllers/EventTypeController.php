<?php

namespace App\Http\Controllers;

use Rizkussef\LaravelCrudApi\Http\Controllers\ApiCrudController;
use App\Services\EventTypeService;

class EventTypeController extends ApiCrudController
{
    public function __construct(EventTypeService $service)
    {
        parent::__construct($service);
    }
}
