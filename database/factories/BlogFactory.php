<?php

namespace Database\Factories;

use App\Models\Blog;
use App\Models\category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Blog>
 */
class BlogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Blog::class;

    public function definition(): array
    {
        return [
            //
            'user_id' => User::inRandomOrder()->first()->id ?? User::factory(), //find a user id in random, if can't find it fall back to factory
            'category_id' => category::inRandomOrder()->first()->id ?? category::factory(),
            'title' => $this->faker->words(4, true),
            'content' => $this->faker->paragraph(10),
            'image' => 'https://picsum.photos/640/480?=' . $this->faker->unique()->randomNumber(),
            'status' => $this->faker->randomElement(['published', 'unpublished']),
        ];
    }
}
