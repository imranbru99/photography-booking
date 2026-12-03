<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotographyBookingParty extends Model
{
    protected $table = 'b0843_party';

    protected $fillable = ['account_name', 'contact_name', 'quantity_count', 'external_ref', 'condition_note', 'renewal_on'];

    protected $casts = ['renewal_on' => 'date'];
}
