<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_add_comment_user_id_null(): void
    {
        $post = Post::factory()->create();

        $this->post(route('comments.store', $post), ['comment' => 'Guest says hi'])
             ->assertRedirect(route('posts.show', $post));

        $this->assertDatabaseHas('comments', [
            'post_id' => $post->id,
            'user_id' => null,
            'comment' => 'Guest says hi',
        ]);
    }

    public function test_authenticated_user_can_add_comment_user_id_set(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();

        $this->actingAs($user)
             ->post(route('comments.store', $post), ['comment' => 'User comment'])
             ->assertRedirect(route('posts.show', $post));

        $this->assertDatabaseHas('comments', [
            'post_id' => $post->id,
            'user_id' => $user->id,
            'comment' => 'User comment',
        ]);
    }

    public function test_only_comment_owner_or_post_owner_can_delete_comment(): void
    {
        $postOwner    = User::factory()->create();
        $commentOwner = User::factory()->create();
        $otherUser    = User::factory()->create();

        $post    = Post::factory()->for($postOwner)->create();
        $comment = Comment::factory()->for($post)->for($commentOwner)->create();

        $this->actingAs($otherUser)
             ->delete(route('comments.destroy', $comment))
             ->assertForbidden();

        $this->actingAs($commentOwner)
             ->delete(route('comments.destroy', $comment))
             ->assertRedirect();

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);

        $comment2 = Comment::factory()->for($post)->for($otherUser)->create();

        $this->actingAs($postOwner)
             ->delete(route('comments.destroy', $comment2))
             ->assertRedirect();

        $this->assertDatabaseMissing('comments', ['id' => $comment2->id]);
    }

    public function test_deleting_post_cascades_its_comments(): void
    {
        $owner = User::factory()->create();
        $post  = Post::factory()->for($owner)->create();

        $c1 = Comment::factory()->for($post)->create(['user_id' => null]);
        $c2 = Comment::factory()->for($post)->create();

        $this->actingAs($owner)
             ->delete(route('posts.destroy', $post))
             ->assertRedirect(route('posts.index'));

        $this->assertDatabaseMissing('comments', ['id' => $c1->id]);
        $this->assertDatabaseMissing('comments', ['id' => $c2->id]);
    }

    public function test_deleting_user_nulls_user_id_on_their_comments(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();

        $comment = Comment::factory()->for($post)->for($user)->create();

        $user->delete();

        $this->assertDatabaseHas('comments', [
            'id'      => $comment->id,
            'post_id' => $post->id,
            'user_id' => null,
        ]);
    }
}
