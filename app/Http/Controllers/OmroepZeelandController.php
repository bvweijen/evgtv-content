<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;

class OmroepZeelandController extends Controller
{
    public function __invoke(int $number): View
    {
        $post = Post::query()
            ->where('origin', 'Omroep Zeeland')
            ->latest('published_at')
            ->offset($number - 1)
            ->first();

        if ($post === null) {
            return view('omroep-zeeland.404');
        }

        return view('omroep-zeeland.show', [
            'post' => $post,
            'title' => 'Omroep Zeeland',
        ]);
    }
}
