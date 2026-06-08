<?php

namespace App\Http\Controllers;

use Rizkussef\LaravelCrudApi\Http\Controllers\ApiCrudController;
use App\Services\GalleryItemService;

class GalleryItemController extends ApiCrudController
{
    public function __construct(GalleryItemService $service)
    {
        parent::__construct($service);
    }
}
