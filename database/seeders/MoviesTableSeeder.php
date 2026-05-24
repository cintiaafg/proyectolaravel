<?php

namespace Database\Seeders;

/*use Illuminate\Database\Console\Seeds\WithoutModelEvents;*/
use App\Models\Movie;
use Illuminate\Database\Seeder;

class MoviesTableSeeder extends Seeder
{
    public function run()
    {
        Movie::truncate();

        $faker = \Faker\Factory::create();

        for ($i = 0; $i < 10; $i++) {

            Movie::create([
                'title' => $faker->sentence,
                'synopsis' => $faker->paragraph,
                'year' => $faker->numberBetween(1980, 2024),
                'cover' => $faker->imageUrl(200,300,'movies')
            ]);

        }
    }
}