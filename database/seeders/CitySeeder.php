<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\City;
use App\Models\Province;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $province = Province::where('code', 'BANTEN')->firstOrFail();

        $cities = [
            ['36.71', 'Kota Tangerang'],
            ['36.72', 'Kota Cilegon'],
            ['36.73', 'Kota Serang'],
            ['36.74', 'Kota Tangerang Selatan'],
        ];

        foreach ($cities as [$code, $name]) {
            City::create([
                'province_id' => $province->id,
                'code' => $code,
                'name' => $name,
            ]);
        }
    }
}
