<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LivreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('livres')->insert([
            [
                'title' => 'Le Petit Prince',
                'author' => 'Antoine de Saint-Exupéry',
                'category' => 'Fiction',
                'published_year' => 1943,
                'isbn' => '978-3-16-148410-0',
            ],
            [
                'title' => '1984',
                'author' => 'George Orwell',
                'category' => 'Dystopian',
                'published_year' => 1949,
                'isbn' => '978-0-452-28423-4',
            ],
            [
                'title' => 'Moby Dick',
                'author' => 'Herman Melville',
                'category' => 'Adventure',
                'published_year' => 1851,
                'isbn' => '978-0-14-243724-7',
            ],
            [
                'title' => 'Pride and Prejudice',
                'author' => 'Jane Austen',
                'category' => 'Romance',
                'published_year' => 1813,
                'isbn' => '978-0-19-953556-9',
            ],
            [
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'category' => 'Tragedy',
                'published_year' => 1925,
                'isbn' => '978-0-7432-7356-5',
            ],
        ]);
    }
}