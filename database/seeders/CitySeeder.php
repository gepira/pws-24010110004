<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Province;
use App\Models\City;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'JAMBI')->firstOrFail();

        City::updateOrCreate(
            ['code' => '15.71'],
            ['province_id' => $province->id, 'name' => 'Kota Jambi']
        );

        City::updateOrCreate(
            ['code' => '15.02'],
            ['province_id' => $province->id, 'name' => 'Kabupaten Merangin']
        );

        City::updateOrCreate(
            ['code' => '15.01'],
            ['province_id' => $province->id, 'name' => 'Kabupaten Kerinci']
        );

        City::updateOrCreate(
            ['code' => '15.03'],
            ['province_id' => $province->id, 'name' => 'Kabupaten Sarolangun']
        );
    }
}
