<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\DB;

class fournisseurTableDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
     {
            $faker = Faker::create();
            foreach (range(1,3) as $index) {
                DB::table('fournisseurs')->insert([
                'adress' => $faker->city,
                'ville' => $faker->city,
                'phone' => $faker->phoneNumber,
                ]);
            }
            }
        
}
