<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;

#[Fillable(['key', 'value'])]
#[Hidden(['created_at', 'updated_at'])]
class SiteSetting extends Model
{
    //
}
