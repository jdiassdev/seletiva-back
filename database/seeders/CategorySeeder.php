<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Invasão Cibernética'],
            ['name' => 'Golpe Virtual'],
            ['name' => 'Vazamento de Dados'],
            ['name' => 'Crime contra a Honra'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
