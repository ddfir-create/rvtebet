<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'arrival_date' => 'date',
        'estimated_arrival' => 'datetime',
    ];

    public function vaccines()
    {
        return $this->belongsToMany(Vaccine::class, 'registration_vaccine', 'registration_id', 'vaccine_id');
    }

    public function biodata()
    {
        return $this->belongsTo(Biodata::class, 'biodata_id');
    }

    public static function getStatusEnumValues(): array
    {
        return ['sudah datang', 'belum datang', 'tidak datang', 'dibatalkan'];
    }
}
