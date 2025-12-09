<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;

class NuNewsController extends Controller
{
    public function algemeen(int $number): View
    {
        return $this->show('NU - Algemeen', $number);
    }

    public function achterklap(int $number): View
    {
        return $this->show('NU - Achterklap', $number);
    }

    public function sport(int $number): View
    {
        return $this->show('NU - Sport', $number);
    }

    private function show(string $title, int $number): View
    {
        $post = Post::query()
            ->where('origin', $title)
            ->latest('published_at')
            ->offset($number - 1)
            ->first();

        if ($post === null) {
            return view('404-news');
        }

        return view('nu.show', [
            'post' => $post,
            'title' => $title,
        ]);
    }
}
