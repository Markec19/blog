<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use App\Models\Comment;
// use App\Models\Post;
// use App\Http\Requests\StoreCommentRequest;

use App\Models\Post;
use App\Models\Comment;
use App\Http\Requests\StoreCommentRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class CommentController extends Controller
{
    public function __construct() {
        $this->middleware('auth')->only('destroy');
    }

    public function store(StoreCommentRequest $request, Post $post) {

        $userId = Auth::id();

        $commentText = $request->input('comment');
        if (is_array($commentText)) {
            $commentText = implode("\n", $commentText);
        }

        $post->comments()->create([
            'user_id' => $userId,
            'comment' => (string) $commentText,
        ]);

        return redirect()
            ->route('posts.show', $post)
            ->with('status', 'Comment has been added');
    }

    public function destroy(Comment $comment) {
        $this->authorize('delete', $comment);
        $comment->delete();

        return redirect()
            ->back()
            ->with('status', 'Comment has been deleted');
    }
}
