<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotographyBookingDiary extends Model
{
    protected $table = 'b0843_diary';

    protected $fillable = ['owner_name', 'entry_body', 'severity', 'witness_name', 'attachment_ref', 'next_step'];

    protected $casts = [];
}
