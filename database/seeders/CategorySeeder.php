<?php

namespace Database\Seeders;

use App\Models\category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        $categories = ['Technology', 'Business', 'Health', 'Education', 'Lifestyle', 'Sports', 'History', 'Entertainment', 'Music']; //if you are using this method you can't run your seeder twice

        foreach ($categories as $category) {
            Category::create(['name' => $category]);
        }
    }
}
