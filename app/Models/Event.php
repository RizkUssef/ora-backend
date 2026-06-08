<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;

#[Fillable(['package_id','event_type_id','title','description','event_date','start_time','end_time','guest_count','status','is_featured'])]
#[Hidden(['created_at', 'updated_at'])]
class Event extends Model
{
    //
}
