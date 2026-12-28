<?php

namespace App\Models;

use App\Models\VaccineAvailabilities;
use Illuminate\Database\Eloquent\Model;

class Vaccine extends Model
{
    protected $guarded = ['id'];

    public function availabilities()
    {
        return $this->belongsToMany(VaccineAvailability::class, 'vaccine_days', 'vaccine_id', 'availability_id');
    }

    public function registrations()
    {
        return $this->belongsToMany(Registration::class, 'registration_vaccine', 'vaccine_id', 'registration_id');
    }
}
