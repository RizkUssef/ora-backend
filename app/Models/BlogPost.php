<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;

#[Fillable(['title', 'slug', 'excerpt', 'body', 'cover_image', 'author_id', 'status','published_at'])]
#[Hidden(['created_at', 'updated_at'])]
class BlogPost extends Model
{
    //
}
