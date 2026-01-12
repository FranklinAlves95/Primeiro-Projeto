<?php

namespace Database\Seeders;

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
        ['name' => 'Salário', 'type' => 'income'],
        ['name' => 'Freelance', 'type' => 'income'],
        ['name' => 'Alimentação', 'type' => 'expense'],
        ['name' => 'Transporte', 'type' => 'expense'],
    ];

    foreach ($categories as $category) {
        \App\Models\Category::create($category);
    }
}

}
