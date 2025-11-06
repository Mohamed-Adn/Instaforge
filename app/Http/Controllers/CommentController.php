<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Post;

class CommentController extends Controller
{
    public function __construct()
    {
        $this->middleware(middleware: 'auth');
    }

    public function store(Request $request, Post $post)
    {
        $data = $request->validate(rules: [
            'comment' => 'required|max:255',
        ]);

        $post->comments()->create(attribute: [
            'comment' => $data['comment'],
            'user_id' => auth()->id(),
        ]);

        return redirect(to: '/posts/'. $post->id);
    }

    public function destroy(Comment $comment)
    {
        if (auth()->id() !== $comment->user_id && auth()->id() !== $comment->post->user_id) {
            abort(code: 403, message: 'Unauthorized action.');
        }

        $postId = $comment->post_id;
        $comment->delete();

        return redirect(to: '/posts/'. $postId);
    }
}
