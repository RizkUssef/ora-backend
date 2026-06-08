<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;

#[Fillable(['package_id', 'event_type_id', 'full_name', 'phone', 'email', 'event_date', 'guest_count', 'message', 'status', 'source'])]
#[Hidden(['created_at', 'updated_at'])]
class Inquire extends Model
{
    //
}
