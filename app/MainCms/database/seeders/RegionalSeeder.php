<?php

namespace App\MainCms\database\seeders;

use App\MainCms\Models\City;
use App\MainCms\Models\Province;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegionalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->createProvince();
        $this->createRegency();
    }

    public function createProvince()
    {
        $csvFile = fopen(base_path("app/MainCMS/database/seeders/CSV/provinces.csv"), "r");
        $firstline = true;

        while (($data = fgetcsv($csvFile, 2000, ",")) !== FALSE) {

            if (!$firstline) {
                Province::create([
                    'code' => $data['0'],
                    'name' => $data['1'],
                    'latitude' => $data['2'],
                    'longitude' => $data['3'],
                    'locked' => true
                ]);
            }

            $firstline = false;
        }

        fclose($csvFile);
    }

    public function createRegency()
    {
        $csvFile = fopen(base_path("app/MainCMS/database/seeders/CSV/regencies.csv"), "r");
        $firstline = true;

        while (($data = fgetcsv($csvFile, 2000, ",")) !== FALSE) {

            if (!$firstline) {
                City::create([
                    'code' => $data['0'],
                    'province_code' => $data['1'],
                    'name' => $data['2'],
                    'latitude' => $data['3'],
                    'longitude' => $data['4'],
                    'locked' => true
                ]);
            }

            $firstline = false;
        }

        fclose($csvFile);
    }
}
