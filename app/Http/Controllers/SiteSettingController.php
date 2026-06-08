<?php

namespace App\Http\Controllers;

use Rizkussef\LaravelCrudApi\Http\Controllers\ApiCrudController;
use App\Services\SiteSettingService;

class SiteSettingController extends ApiCrudController
{
    public function __construct(SiteSettingService $service)
    {
        parent::__construct($service);
    }
}
