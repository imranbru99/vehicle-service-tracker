<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleServiceTrackerCrew extends Model
{
    protected $table = 'b0732_crew';

    protected $fillable = ['role_title', 'hours_week', 'station_name', 'skill_name', 'review_on', 'emergency_name'];

    protected $casts = ['review_on' => 'date'];
}
