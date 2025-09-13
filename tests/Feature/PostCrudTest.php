<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_index_and_show(): void
    {
        $post = Post::factory()->create();

        $this->get(route('posts.index'))->assertOk();
        $this->get(route('posts.show', $post))->assertOk();
    }

    public function test_guest_is_redirected_from_mutating_post_routes(): void
    {
        $post = Post::factory()->create();

        $this->get(route('posts.create'))->assertRedirect(route('login'));
        $this->post(route('posts.store'), [])->assertRedirect(route('login'));
        $this->get(route('posts.edit', $post))->assertRedirect(route('login'));
        $this->put(route('posts.update', $post), [])->assertRedirect(route('login'));
        $this->delete(route('posts.destroy', $post))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_create_a_post(): void
    {
        $user = User::factory()->create();

        $payload = ['title' => 'Test title', 'content' => 'Test content'];
        $this->actingAs($user)
            ->post(route('posts.store'), $payload)
            ->assertRedirect();

        $this->assertDatabaseHas('posts', [
            'user_id' => $user->id,
            'title'   => 'Test title',
            'content' => 'Test content',
        ]);
    }

    public function test_post_validation_title_and_content_required(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('posts.store'), ['content' => 'only content'])
            ->assertSessionHasErrors(['title']);

        $this->actingAs($user)
            ->post(route('posts.store'), ['title' => 'only title'])
            ->assertSessionHasErrors(['content']);
    }

    public function test_only_owner_can_edit_update_delete_a_post(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $post  = Post::factory()->for($owner)->create();

        $this->actingAs($owner)->get(route('posts.edit', $post))->assertOk();

        $this->actingAs($owner)
            ->put(route('posts.update', $post), ['title' => 'Updated', 'content' => 'Updated body'])
            ->assertRedirect();

        $this->actingAs($owner)
            ->delete(route('posts.destroy', $post))
            ->assertRedirect(route('posts.index'));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);

        $post2 = Post::factory()->for($owner)->create();

        $this->actingAs($other)->get(route('posts.edit', $post2))->assertForbidden();
        $this->actingAs($other)->put(route('posts.update', $post2), ['title' => 'x', 'content' => 'y'])->assertForbidden();
        $this->actingAs($other)->delete(route('posts.destroy', $post2))->assertForbidden();
    }
}
