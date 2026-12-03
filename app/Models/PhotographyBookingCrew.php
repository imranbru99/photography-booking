<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotographyBookingCrew extends Model
{
    protected $table = 'b0843_crew';

    protected $fillable = ['emergency_name', 'hourly_rate', 'hired_on', 'hours_week', 'overtime_ok', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
