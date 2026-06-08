<?php

namespace App\Http\Controllers;

use Rizkussef\LaravelCrudApi\Http\Controllers\ApiCrudController;
use App\Services\BlogPostService;

class BlogPostController extends ApiCrudController
{
    public function __construct(BlogPostService $service)
    {
        parent::__construct($service);
    }
}
