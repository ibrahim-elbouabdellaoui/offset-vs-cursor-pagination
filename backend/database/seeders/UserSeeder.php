<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

use Faker\Factory as Faker;


class UserSeeder extends Seeder
{
    

    public function run(): void
    {
        $faker = Faker::create() ;

        $batchSize = 1000 ;
        $total = 1000000 ;

        for( $i = 0 ; $i < $total ; $i += $batchSize ){

            $users = [] ;

            for( $j = 0 ; $j < $batchSize ; $j++ ){

                $users[] = [
                    'nom' => $faker->name ,
                    'age' => $faker->numberBetween(18,70) ,
                    'email' => $faker->unique()->safeEmail ,
                    'phone' => $faker->phoneNumber,
                    'adresse' => $faker->address,
                    'created_at' => now(),
                    'updated_at' => now()
                ] ;
            }

            User::insert($users) ;

        }
    }
}
