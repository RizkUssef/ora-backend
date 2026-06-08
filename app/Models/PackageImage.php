<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;

#[Fillable(['package_id', 'url', 'sort_order'])]
#[Hidden(['created_at', 'updated_at'])]
class PackageImage extends Model
{
    //
}
