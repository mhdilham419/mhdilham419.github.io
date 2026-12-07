<?php

namespace App\Http\Controllers;

use App\Support\DummyCatalog;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        return view('blog.index', [
            'posts' => DummyCatalog::posts(),
        ]);
    }

    public function show(string $slug): View
    {
        $post = DummyCatalog::findPostBySlug($slug);
        abort_if($post === null, 404);

        return view('blog.show', [
            'post' => $post,
            'recentPosts' => array_slice(DummyCatalog::posts(), 0, 3),
        ]);
    }
}
