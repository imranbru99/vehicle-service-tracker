<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleServiceTrackerCash extends Model
{
    protected $table = 'b0732_cash';

    protected $fillable = ['payer_name', 'tax_amount', 'method_name', 'currency_code', 'approved_flag', 'money_note'];

    protected $casts = ['tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
