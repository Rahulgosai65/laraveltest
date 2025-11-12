<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\State;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $states = State::all();
        
        if ($states->isEmpty()) {
            return;
        }

        $cities = [
            // Maharashtra cities
            'Maharashtra' => ['Mumbai', 'Pune', 'Nagpur', 'Nashik', 'Aurangabad'],
            // Karnataka cities  
            'Karnataka' => ['Bangalore', 'Mysore', 'Hubli', 'Mangalore', 'Belgaum'],
            // Tamil Nadu cities
            'Tamil Nadu' => ['Chennai', 'Coimbatore', 'Madurai', 'Salem', 'Tiruchirappalli'],
            // Gujarat cities
            'Gujarat' => ['Ahmedabad', 'Surat', 'Vadodara', 'Rajkot', 'Bhavnagar'],
            // Delhi
            'Delhi' => ['New Delhi', 'Delhi Cantonment', 'Karol Bagh', 'Lajpat Nagar'],
        ];

        foreach ($cities as $stateName => $cityList) {
            $state = $states->where('state', $stateName)->first();
            if ($state) {
                foreach ($cityList as $cityName) {
                    City::create([
                        'city' => $cityName,
                        'state_id' => $state->id,
                        'created_by' => 'System',
                        'modified_by' => 'System'
                    ]);
                }
            }
        }
    }
}