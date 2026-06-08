<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;

#[Fillable(['booking_id', 'amount', 'payment_method', 'payment_date', 'reference_number', 'notes'])]
#[Hidden(['created_at', 'updated_at'])]
class BookingPayment extends Model
{
    //
}
