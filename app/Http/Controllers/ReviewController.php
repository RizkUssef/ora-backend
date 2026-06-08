<?php

namespace App\Http\Controllers;

use Rizkussef\LaravelCrudApi\Http\Controllers\ApiCrudController;
use App\Services\ReviewService;

class ReviewController extends ApiCrudController
{
    public function __construct(ReviewService $service)
    {
        parent::__construct($service);
    }
}
