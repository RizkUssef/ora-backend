<?php

namespace App\Http\Controllers;

use Rizkussef\LaravelCrudApi\Http\Controllers\ApiCrudController;
use App\Services\BookingPaymentService;

class BookingPaymentController extends ApiCrudController
{
    public function __construct(BookingPaymentService $service)
    {
        parent::__construct($service);
    }
}
