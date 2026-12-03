<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelDashboardCash extends Model
{
    protected $table = 'b0555_cash';

    protected $fillable = ['money_title', 'issued_on', 'money_state', 'receipt_sent', 'currency_code', 'approved_flag'];

    protected $casts = ['issued_on' => 'date', 'receipt_sent' => 'boolean', 'approved_flag' => 'boolean'];
}
