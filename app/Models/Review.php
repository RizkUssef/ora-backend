<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;

#[Fillable(['booking_id','event_type_id', 'client_name', 'couple_names', 'event_date', 'rating', 'review_text', 'photo_url', 'is_featured', 'is_approved'])]
#[Hidden(['created_at', 'updated_at'])]
class Review extends Model
{
    //
}
