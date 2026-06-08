<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;

#[Fillable(['name', 'role', 'bio', 'photo_url', 'sort_order', 'is_active'])]
#[Hidden(['created_at', 'updated_at'])]
class TeamMember extends Model
{
    //
}
