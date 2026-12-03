<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotographyBookingRecord extends Model
{
    protected $table = 'b0843_record';

    protected $fillable = ['job_title', 'booked_for', 'qty_done', 'window_start', 'tax_amount', 'source_name'];

    protected $casts = ['booked_for' => 'datetime', 'window_start' => 'datetime', 'tax_amount' => 'decimal:2'];
}
