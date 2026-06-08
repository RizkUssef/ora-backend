<?php

namespace App\Http\Controllers;

use Rizkussef\LaravelCrudApi\Http\Controllers\ApiCrudController;
use App\Services\FaqService;

class FaqController extends ApiCrudController
{
    public function __construct(FaqService $service)
    {
        parent::__construct($service);
    }
}
