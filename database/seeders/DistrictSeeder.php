<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\District;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $districts = [
            ['city_id' => 1, 'code' => '157101', 'name' => 'Jambi Selatan'],
            ['city_id' => 1, 'code' => '157102', 'name' => 'Jambi Timur'],
            ['city_id' => 1, 'code' => '157103', 'name' => 'Jelutung'],
            ['city_id' => 1, 'code' => '157104', 'name' => 'Pasar Jambi'],
            ['city_id' => 2, 'code' => '150101', 'name' => 'Bangko'],
            ['city_id' => 2, 'code' => '150102', 'name' => 'Pamenang'],
            ['city_id' => 3, 'code' => '150401', 'name' => 'Gunung Raya'],
            ['city_id' => 4, 'code' => '150501', 'name' => 'Sarolangun'],
        ];

        foreach ($districts as $district) {
            District::create($district);
        }
    }
}
