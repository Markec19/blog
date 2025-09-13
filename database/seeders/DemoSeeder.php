<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Comment;
use App\Models\User;
use App\Models\Post;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $demo = User::factory()->create([
            'name'     => 'User1',
            'email'    => 'user1@example.com',
            'password' => Hash::make('password'),
        ]);

        $admin = User::factory()->create([
            'name'     => 'Admin',
            'email'    => 'admin@example.com',
            'password' => Hash::make('admin'),
            'role'     => User::ROLE_ADMIN,
        ]);
        

        $others = User::factory()->count(3)->create();
        $users  = collect([$demo, $admin])->merge($others);

        $posts = [];

        foreach ($users as $user) {
            $post = Post::factory()->for($user)->create();
            $posts[] = $post;

            $commentAuthor = $users->where('id', '!=', $user->id)->random();
            Comment::factory()->for($post)->for($commentAuthor)->create();
        }

        $extraPost = Post::factory()->for($demo)->create();
        $posts[] = $extraPost;

        Comment::factory()->for($extraPost)->guest()->create();
    }
}
