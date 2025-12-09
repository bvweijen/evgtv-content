<?php

namespace App\Support;

use App\Models\Post;
use Illuminate\Support\Facades\Date;
use Vedmant\FeedReader\FeedReader;

class RssFeed
{
    public function __construct(
        private FeedReader $feedReader,
    ) {
    }

    public function fetch(string $url, string $origin): bool
    {
        $feed = $this->feedReader->read($url);

        if ($feed->error !== null) {
            return false;
        }

        $latestPosts = Post::query()
            ->select('guid')
            ->where('origin', $origin)
            ->latest('published_at')
            ->limit(20)
            ->get();

        foreach ($feed->get_items(0, 7) as $post) {
            if ($latestPosts->contains('guid', '=', $post->get_id())) {
                continue;
            }

            $model = new Post();
            $model->guid = $post->get_id();
            $model->title = $post->get_title();
            $model->description = $post->get_content();
            $model->categories = $post->get_categories() ?? [];
            $model->image_url = $post->get_enclosure()?->get_link();
            $model->published_at = Date::parse($post->get_gmdate());
            $model->url = $post->get_link();
            $model->origin = $origin;
            $model->save();
        }

        return true;
    }
}
