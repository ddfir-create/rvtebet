<?php

namespace Database\Seeders;

use App\Models\WhatsappToken;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WhatsappTokenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        WhatsappToken::create([
            'token' => '###############'
        ]);
    }
}