<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleServiceTrackerDiary extends Model
{
    protected $table = 'b0732_diary';

    protected $fillable = ['owner_name', 'location_name', 'closed_flag', 'attachment_ref', 'next_step', 'happened_at'];

    protected $casts = ['closed_flag' => 'boolean', 'happened_at' => 'datetime'];
}
