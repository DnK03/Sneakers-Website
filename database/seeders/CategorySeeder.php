<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Running',
                'slug' => 'running',
                'description' => 'Adidași perfecți pentru alergare și performanță sportivă',
            ],
            [
                'name' => 'Basketball',
                'slug' => 'basketball',
                'description' => 'Adidași специализați pentru baschet cu suport maxim',
            ],
            [
                'name' => 'Casual',
                'slug' => 'casual',
                'description' => 'Adidași stilati pentru purtare zilnică',
            ],
            [
                'name' => 'Sport',
                'slug' => 'sport',
                'description' => 'Adidași pentru diverse activități sportive',
            ],
            [
                'name' => 'Lifestyle',
                'slug' => 'lifestyle',
                'description' => 'Adidași trendy și fashion pentru orice ocazie',
            ],
            [
                'name' => 'Training',
                'slug' => 'training',
                'description' => 'Adidași pentru antrenamente și fitness',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
