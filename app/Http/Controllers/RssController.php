<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;

class RssController extends Controller
{
    public function __invoke(string $type, int $number): View
    {
        if (!config()->has("rss.{$type}")) {
            abort(404);
        }

        $post = Post::query()
            ->where('origin', $type)
            ->latest('published_at')
            ->offset($number - 1)
            ->first();

        if ($post === null) {
            abort(404, 'No posts found');
        }

        return view(config("rss.{$type}.view"), [
            'post' => $post,
            'title' => config("rss.{$type}.title"),
            'rss' => config("rss.{$type}"),
        ]);
    }
}
