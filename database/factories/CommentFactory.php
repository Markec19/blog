<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Comment;
use App\Models\User;
use App\Models\Post;

class CommentFactory extends Factory
{
    protected $model = Comment::class;

    public function definition(): array
    {
        $created = fake()->dateTimeBetween('-6 months', 'now');

        return [
            'post_id'    => Post::factory(),
            'user_id'    => User::factory(),
            'comment'    => fake()->sentences(mt_rand(1, 3), true),
            'created_at' => $created,
            'updated_at' => $created,
        ];
    }

    public function guest(): self
    {
        return $this->state(fn () => ['user_id' => null]);
    }
}
