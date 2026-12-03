<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotographyBookingCash extends Model
{
    protected $table = 'b0843_cash';

    protected $fillable = ['reference_code', 'chase_on', 'receipt_sent', 'approved_flag', 'due_on', 'net_amount'];

    protected $casts = ['chase_on' => 'date', 'receipt_sent' => 'boolean', 'approved_flag' => 'boolean', 'due_on' => 'date', 'net_amount' => 'decimal:2'];
}
