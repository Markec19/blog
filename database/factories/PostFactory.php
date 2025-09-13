<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Post;
use App\Models\User;

class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition(): array
    {
        $created = fake()->dateTimeBetween('-6 months', 'now');

        return [
            'user_id'    => User::factory(),
            'title'      => rtrim(fake()->sentence(mt_rand(3, 8)), '.'),
            'content'    => fake()->paragraphs(mt_rand(2, 5), true),
            'created_at' => $created,
            'updated_at' => $created,
        ];
    }
}
