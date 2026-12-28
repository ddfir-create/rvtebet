<?php

namespace Database\Seeders;

use App\Models\ServiceDuration;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceDurationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ServiceDuration::create([
            'duration' => 7
        ]);
    }
}