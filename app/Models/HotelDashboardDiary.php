<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelDashboardDiary extends Model
{
    protected $table = 'b0555_diary';

    protected $fillable = ['entry_title', 'owner_name', 'closed_flag', 'attachment_ref', 'minutes_spent', 'cost_impact'];

    protected $casts = ['closed_flag' => 'boolean', 'cost_impact' => 'decimal:2'];
}
