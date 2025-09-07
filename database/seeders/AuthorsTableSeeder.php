<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorsTableSeeder extends Seeder
{
    public function run(): void
    {
        $authors = [
            'J.K. Rowling',
            'George R.R. Martin',
            'J.R.R. Tolkien',
            'Agatha Christie',
            'Stephen King',
        ];

        foreach ($authors as $authorName) {
            Author::create(['name' => $authorName]);
        }
    }
}
