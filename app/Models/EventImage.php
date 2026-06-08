<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;

#[Fillable(['event_id', 'url', 'alt_text','sort_order'])]
#[Hidden(['created_at', 'updated_at'])]
class EventImage extends Model
{
    //
}
