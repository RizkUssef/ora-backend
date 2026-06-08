<?php

namespace App\Http\Controllers;

use Rizkussef\LaravelCrudApi\Http\Controllers\ApiCrudController;
use App\Services\InquireService;

class InquireController extends ApiCrudController
{
    public function __construct(InquireService $service)
    {
        parent::__construct($service);
    }
}
