<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\City;
use App\Models\District;

class DistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            '36.71' => [['36.71.01', 'Ciledug'], ['36.71.02', 'Larangan']],
            '36.72' => [['36.72.01', 'Cibeber'], ['36.72.02', 'Cilegon']],
            '36.73' => [['36.73.01', 'Serang'], ['36.73.02', 'Kasemen']],
            '36.74' => [['36.74.01', 'Serpong'], ['36.74.02', 'Serpong Utara']],
        ];

        foreach ($data as $cityCode => $districts) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($districts as [$code, $name]) {
                District::create([
                    'city_id' => $city->id,
                    'code' => $code,
                    'name' => $name,
                ]);
            }
        }
    }
}
