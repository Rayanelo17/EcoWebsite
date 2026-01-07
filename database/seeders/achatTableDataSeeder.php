<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\DB;

class achatTableDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $fake = Faker::create();
        foreach(range(1,10) as $index){
            DB::table('achates')->insert([
            'datachat' => $fake->date('Y-m-d'),
            'client' => $index
            ]);
        }
    }
}
