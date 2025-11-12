<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        Country::create([
            'country' => 'India',
            'created_by' => 'System',
            'modified_by' => 'System'
        ]);
    }
}