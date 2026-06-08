<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;

#[Fillable(['inquiry_id', 'package_id', 'event_type_id', 'client_name', 'client_email', 'client_phone', 'event_date', 'start_time', 'end_time', 'guest_count', 'total_price', 'deposit_amount', 'deposit_paid_at', 'status', 'notes', 'uq_bookings_date'])]
#[Hidden(['created_at', 'updated_at'])]
class Booking extends Model
{
    //
}
