<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            '61.01' => [
                ['code' => '61.01.01', 'name' => 'Sambas'],
                ['code' => '61.01.02', 'name' => 'Teluk Keramat'],
            ],
            '61.02' => [
                ['code' => '61.02.01', 'name' => 'Mempawah Hilir'],
                ['code' => '61.02.18', 'name' => 'Mempawah Timur'],
            ],
            '61.71' => [
                ['code' => '61.71.01', 'name' => 'Pontianak Selatan'],
                ['code' => '61.71.02', 'name' => 'Pontianak Timur'],
            ],
            '61.72' => [
                ['code' => '61.72.01', 'name' => 'Singkawang Tengah'],
                ['code' => '61.72.02', 'name' => 'Singkawang Barat'],
            ],
        ];

        foreach ($data as $cityCode => $districts) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($districts as $district) {
                District::create([
                    'city_id' => $city->id,
                    'code' => $district['code'],
                    'name' => $district['name'],
                ]);
            }
        }
    }
}