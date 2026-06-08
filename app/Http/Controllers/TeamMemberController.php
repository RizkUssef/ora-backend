<?php

namespace App\Http\Controllers;

use Rizkussef\LaravelCrudApi\Http\Controllers\ApiCrudController;
use App\Services\TeamMemberService;

class TeamMemberController extends ApiCrudController
{
    public function __construct(TeamMemberService $service)
    {
        parent::__construct($service);
    }
}
