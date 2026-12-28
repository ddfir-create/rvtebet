<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VaccineAvailability extends Model
{
    protected $guarded = ['id'];

    public function vaccines()
    {
        return $this->belongsToMany(Vaccine::class, 'vaccine_days', 'availability_id', 'vaccine_id');
    }
}
