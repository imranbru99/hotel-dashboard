<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelDashboardParty extends Model
{
    protected $table = 'b0555_party';

    protected $fillable = ['guest_name', 'folio_no', 'nights', 'owner_name', 'handler_name', 'approved_flag'];

    protected $casts = ['approved_flag' => 'boolean'];
}
