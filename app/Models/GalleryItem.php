<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;

#[Fillable(['gallery_category_id', 'url', 'thumbnail_url', 'type', 'caption', 'event_date', 'is_featured', 'sort_order'])]
#[Hidden(['created_at', 'updated_at'])]
class GalleryItem extends Model
{
    //
}
