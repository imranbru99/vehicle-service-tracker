<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleServiceTrackerParty extends Model
{
    protected $table = 'b0732_party';

    protected $fillable = ['account_name', 'contact_name', 'opened_on', 'approved_flag', 'renewal_on', 'sequence_no'];

    protected $casts = ['opened_on' => 'date', 'approved_flag' => 'boolean', 'renewal_on' => 'date'];
}
