<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;

#[Fillable(['name', 'slug', 'icon'])]
#[Hidden(['created_at', 'updated_at'])]
class EventType extends Model
{
    //
}
