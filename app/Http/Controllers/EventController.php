<?php

namespace App\Http\Controllers;

use Rizkussef\LaravelCrudApi\Http\Controllers\ApiCrudController;
use App\Services\EventService;

class EventController extends ApiCrudController
{
    public function __construct(EventService $service)
    {
        parent::__construct($service);
    }
}
