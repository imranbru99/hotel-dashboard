<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelDashboardCrew extends Model
{
    protected $table = 'b0555_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'phone_no', 'active_crew', 'station_name', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean'];
}
