<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleServiceTrackerSupply extends Model
{
    protected $table = 'b0732_supply';

    protected $fillable = ['item_name', 'preferred', 'contract_until', 'supply_note', 'tax_number', 'currency_code'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
