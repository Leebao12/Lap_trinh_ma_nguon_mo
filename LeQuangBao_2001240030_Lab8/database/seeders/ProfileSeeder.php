<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Faker\Factory as Faker;

class ProfileSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('vi_VN');

        User::factory()->count(5)->create()
            ->each(function ($user) use ($faker) {

                $user->profile()->create([
                    'address' => $faker->address,
                    'phone' => $faker->numerify('0#########')
                ]);

            });
    }
}