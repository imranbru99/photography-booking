<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotographyBookingSupply extends Model
{
    protected $table = 'b0843_supply';

    protected $fillable = ['tax_number', 'currency_code', 'pack_qty', 'lead_days', 'quality_ok', 'supply_note'];

    protected $casts = ['quality_ok' => 'boolean'];
}
