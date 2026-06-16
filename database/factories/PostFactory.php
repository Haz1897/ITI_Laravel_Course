<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    public function definition(): array
    {
        $title = fake()->unique()->sentence(5);
        return [
            'user_id' => User::pluck('id')->random(),
            'title' => $title,
            'slug' => Str::slug($title),
            'content' => fake()->paragraph(3),
        ];
    }
}
