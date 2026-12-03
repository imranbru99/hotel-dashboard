<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelDashboardRecord extends Model
{
    protected $table = 'b0555_record';

    protected $fillable = ['folio_no', 'room_code', 'checked_in', 'owner_name', 'source_name', 'sequence_no'];

    protected $casts = ['checked_in' => 'boolean'];
}
