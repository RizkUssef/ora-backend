<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;

#[Fillable(['name', 'slug', 'description', 'price_from', 'price_to', 'currency', 'duration_hours', 'capacity_min', 'capacity_max', 'is_featured', 'is_active', 'sort_order'])]
#[Hidden(['created_at', 'updated_at'])]
class Package extends Model
{
    //
}
