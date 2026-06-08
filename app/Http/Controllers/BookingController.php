<?php

namespace App\Http\Controllers;

use Rizkussef\LaravelCrudApi\Http\Controllers\ApiCrudController;
use App\Services\BookingService;

class BookingController extends ApiCrudController
{
    public function __construct(BookingService $service)
    {
        parent::__construct($service);
    }
}
