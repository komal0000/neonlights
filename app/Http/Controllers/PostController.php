<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        return view('posts.index', ['posts' => Post::published()->paginate(9)]);
    }

    public function show(Post $post): View
    {
        abort_unless((bool) $post->published_at?->isPast(), 404);

        return view('posts.show', compact('post'));
    }
}
