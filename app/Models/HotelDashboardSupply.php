<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelDashboardSupply extends Model
{
    protected $table = 'b0555_supply';

    protected $fillable = ['supplier_name', 'pack_qty', 'lead_days', 'preferred', 'contract_until', 'currency_code'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
