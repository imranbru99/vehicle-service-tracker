<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleServiceTrackerRecord extends Model
{
    protected $table = 'b0732_record';

    protected $fillable = ['job_card', 'plate_no', 'bay_note', 'quantity_count', 'money_amount', 'renewal_on'];

    protected $casts = ['money_amount' => 'decimal:2', 'renewal_on' => 'date'];
}
