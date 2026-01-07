<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
      $faker = Faker::create();
      foreach ( range(1, 100) as $index ){
            DB::table('clients')->insert([
                'cin' => $index,
                'nom' => $faker->lastName, 
                'prenom' => $faker->firstName,
                'dateNaissance' => $faker->date('Y-m-d'),
                'phone' => $faker->phoneNumber,
                'email' => $faker->email,
                'adresse' => $faker->city
            ]);
      }
    }
}
