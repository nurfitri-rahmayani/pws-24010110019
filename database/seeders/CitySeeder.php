<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'KALBAR')->firstOrFail();

        $cities = [
            ['code' => '61.01', 'name' => 'Kabupaten Sambas'],
            ['code' => '61.02', 'name' => 'Kabupaten Mempawah'],
            ['code' => '61.71', 'name' => 'Kota Pontianak'],
            ['code' => '61.72', 'name' => 'Kota Singkawang'],
        ];

        foreach ($cities as $city) {
            City::create([
                'province_id' => $province->id,
                'code' => $city['code'],
                'name' => $city['name'],
            ]);
        }
    }
}