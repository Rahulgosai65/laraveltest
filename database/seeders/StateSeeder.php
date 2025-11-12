<?php

namespace Database\Seeders;

use App\Models\State;
use App\Models\Country;
use Illuminate\Database\Seeder;

class StateSeeder extends Seeder
{
    public function run(): void
    {
        $india = Country::where('country', 'India')->first();
        
        if (!$india) {
            return;
        }

        $indianStates = [
            ['state' => 'Andhra Pradesh', 'state_code' => 37],
            ['state' => 'Arunachal Pradesh', 'state_code' => 12],
            ['state' => 'Assam', 'state_code' => 18],
            ['state' => 'Bihar', 'state_code' => 10],
            ['state' => 'Chhattisgarh', 'state_code' => 22],
            ['state' => 'Goa', 'state_code' => 30],
            ['state' => 'Gujarat', 'state_code' => 24],
            ['state' => 'Haryana', 'state_code' => 6],
            ['state' => 'Himachal Pradesh', 'state_code' => 2],
            ['state' => 'Jharkhand', 'state_code' => 20],
            ['state' => 'Karnataka', 'state_code' => 29],
            ['state' => 'Kerala', 'state_code' => 32],
            ['state' => 'Madhya Pradesh', 'state_code' => 23],
            ['state' => 'Maharashtra', 'state_code' => 27],
            ['state' => 'Manipur', 'state_code' => 14],
            ['state' => 'Meghalaya', 'state_code' => 17],
            ['state' => 'Mizoram', 'state_code' => 15],
            ['state' => 'Nagaland', 'state_code' => 13],
            ['state' => 'Odisha', 'state_code' => 21],
            ['state' => 'Punjab', 'state_code' => 3],
            ['state' => 'Rajasthan', 'state_code' => 8],
            ['state' => 'Sikkim', 'state_code' => 11],
            ['state' => 'Tamil Nadu', 'state_code' => 33],
            ['state' => 'Telangana', 'state_code' => 36],
            ['state' => 'Tripura', 'state_code' => 16],
            ['state' => 'Uttar Pradesh', 'state_code' => 9],
            ['state' => 'Uttarakhand', 'state_code' => 5],
            ['state' => 'West Bengal', 'state_code' => 19],
            ['state' => 'Andaman and Nicobar Islands', 'state_code' => 35],
            ['state' => 'Chandigarh', 'state_code' => 4],
            ['state' => 'Dadra and Nagar Haveli and Daman and Diu', 'state_code' => 26],
            ['state' => 'Delhi', 'state_code' => 7],
            ['state' => 'Jammu and Kashmir', 'state_code' => 1],
            ['state' => 'Ladakh', 'state_code' => 38],
            ['state' => 'Lakshadweep', 'state_code' => 31],
            ['state' => 'Puducherry', 'state_code' => 34],
        ];

        foreach ($indianStates as $stateData) {
            State::create([
                'state' => $stateData['state'],
                'state_code' => $stateData['state_code'],
                'country_id' => $india->id,
                'created_by' => 'System',
                'modified_by' => 'System'
            ]);
        }
    }
}