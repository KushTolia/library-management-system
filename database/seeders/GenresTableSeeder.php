<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Genre;

class GenresTableSeeder extends Seeder
{
    public function run(): void
    {
        $genres = [
            'Fantasy',
            'Science Fiction',
            'Mystery',
            'Thriller',
            'Horror',
        ];

        foreach ($genres as $genreName) {
            Genre::create(['name' => $genreName]);
        }
    }
}
