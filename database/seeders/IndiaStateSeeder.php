<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Country;
use App\Models\State;

class IndiaStateSeeder extends Seeder
{
    public function run(): void
    {
        $india = Country::firstOrCreate(
            ['iso_code' => 'IN'],
            ['name' => 'India', 'phone_code' => '+91']
        );

        $states = [
            'JK' => ['name' => 'Jammu and Kashmir', 'gst_code' => '01'],
            'HP' => ['name' => 'Himachal Pradesh', 'gst_code' => '02'],
            'PB' => ['name' => 'Punjab', 'gst_code' => '03'],
            'CH' => ['name' => 'Chandigarh', 'gst_code' => '04'],
            'UT' => ['name' => 'Uttarakhand', 'gst_code' => '05'],
            'HR' => ['name' => 'Haryana', 'gst_code' => '06'],
            'DL' => ['name' => 'Delhi', 'gst_code' => '07'],
            'RJ' => ['name' => 'Rajasthan', 'gst_code' => '08'],
            'UP' => ['name' => 'Uttar Pradesh', 'gst_code' => '09'],
            'BR' => ['name' => 'Bihar', 'gst_code' => '10'],
            'SK' => ['name' => 'Sikkim', 'gst_code' => '11'],
            'AR' => ['name' => 'Arunachal Pradesh', 'gst_code' => '12'],
            'NL' => ['name' => 'Nagaland', 'gst_code' => '13'],
            'MN' => ['name' => 'Manipur', 'gst_code' => '14'],
            'MZ' => ['name' => 'Mizoram', 'gst_code' => '15'],
            'TR' => ['name' => 'Tripura', 'gst_code' => '16'],
            'ML' => ['name' => 'Meghalaya', 'gst_code' => '17'],
            'AS' => ['name' => 'Assam', 'gst_code' => '18'],
            'WB' => ['name' => 'West Bengal', 'gst_code' => '19'],
            'JH' => ['name' => 'Jharkhand', 'gst_code' => '20'],
            'OR' => ['name' => 'Odisha', 'gst_code' => '21'],
            'CT' => ['name' => 'Chhattisgarh', 'gst_code' => '22'],
            'MP' => ['name' => 'Madhya Pradesh', 'gst_code' => '23'],
            'GJ' => ['name' => 'Gujarat', 'gst_code' => '24'],
            'DN' => ['name' => 'Dadra and Nagar Haveli and Daman and Diu', 'gst_code' => '26'],
            'MH' => ['name' => 'Maharashtra', 'gst_code' => '27'],
            'KA' => ['name' => 'Karnataka', 'gst_code' => '29'],
            'GA' => ['name' => 'Goa', 'gst_code' => '30'],
            'LD' => ['name' => 'Lakshadweep', 'gst_code' => '31'],
            'KL' => ['name' => 'Kerala', 'gst_code' => '32'],
            'TN' => ['name' => 'Tamil Nadu', 'gst_code' => '33'],
            'PY' => ['name' => 'Puducherry', 'gst_code' => '34'],
            'AN' => ['name' => 'Andaman and Nicobar Islands', 'gst_code' => '35'],
            'TG' => ['name' => 'Telangana', 'gst_code' => '36'],
            'AP' => ['name' => 'Andhra Pradesh', 'gst_code' => '37'],
            'LA' => ['name' => 'Ladakh', 'gst_code' => '38'],
        ];

        foreach ($states as $code => $data) {
            State::updateOrCreate(
                ['country_id' => $india->id, 'code' => $code],
                ['name' => $data['name'], 'gst_code' => $data['gst_code'], 'is_active' => true]
            );
        }
    }
}
