<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Uom;

class UomSeeder extends Seeder
{
    public function run(): void
    {
        $uoms = [
            'BAG' => 'BAGS',
            'BAL' => 'BALE',
            'BDL' => 'BUNDLES',
            'BKL' => 'BUCKLES',
            'BOU' => 'BILLION OF UNITS',
            'BOX' => 'BOX',
            'BTL' => 'BOTTLES',
            'BUN' => 'BUNCHES',
            'CAN' => 'CANS',
            'CBM' => 'CUBIC METERS',
            'CCM' => 'CUBIC CENTIMETERS',
            'CMS' => 'CENTIMETERS',
            'CTN' => 'CARTONS',
            'DOZ' => 'DOZENS',
            'DRM' => 'DRUMS',
            'GGK' => 'GREAT GROSS',
            'GMS' => 'GRAMS',
            'GRS' => 'GROSS',
            'GYD' => 'GROSS YARDS',
            'KGS' => 'KILOGRAMS',
            'KLR' => 'KILOLITRE',
            'KME' => 'KILOMETRE',
            'MLT' => 'MILLILITRE',
            'MTR' => 'METERS',
            'MTS' => 'METRIC TON',
            'NOS' => 'NUMBERS',
            'PAC' => 'PACKS',
            'PCS' => 'PIECES',
            'PRS' => 'PAIRS',
            'QTL' => 'QUINTAL',
            'ROL' => 'ROLLS',
            'SET' => 'SETS',
            'SQF' => 'SQUARE FEET',
            'SQM' => 'SQUARE METERS',
            'SQY' => 'SQUARE YARDS',
            'TBS' => 'TABLETS',
            'TGM' => 'TEN GROSS',
            'THD' => 'THOUSANDS',
            'TON' => 'TONNES',
            'TUB' => 'TUBES',
            'UGS' => 'US GALLONS',
            'YDS' => 'YARDS'
        ];

        foreach ($uoms as $code => $name) {
            Uom::updateOrCreate(
                ['code' => $code],
                ['name' => $name, 'is_active' => true]
            );
        }
    }
}
