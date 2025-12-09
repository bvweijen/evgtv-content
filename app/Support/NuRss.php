<?php

namespace App\Support;

use App\Models\Post;
use Illuminate\Support\Facades\Date;
use SimplePie\Item;
use Vedmant\FeedReader\FeedReader;

class NuRss
{
    public function __construct(
        private FeedReader $feedReader,
    ) {
    }

    public function item(string $category, int $number): ?Item
    {
        $feed = $this->feedReader->read("https://www.nu.nl/rss/{$category}");

        if ($feed->error !== null) {
            return null;
        }

        return $feed->get_item($number);
    }

    public function fetch(string $category): bool
    {
        $feed = $this->feedReader->read("https://www.nu.nl/rss/{$category}");

        if ($feed->error !== null) {
            return false;
        }

        $latestPosts = Post::query()
            ->select('guid')
            ->where('origin', $feed->get_title())
            ->latest('published_at')
            ->limit(20)
            ->get();

        foreach ($feed->get_items(0, 6) as $post) {
            if ($latestPosts->contains('guid', '=', $post->get_id())) {
                continue;
            }

            $model = new Post();
            $model->guid = $post->get_id();
            $model->title = $post->get_title();
            $model->description = $post->get_content();
            $model->categories = $post->get_categories();
            $model->image_url = $post->get_enclosure()?->get_link();
            $model->published_at = Date::parse($post->get_date());
            $model->url = $post->get_link();
            $model->origin = $feed->get_title();
            $model->save();
        }

        return true;
    }
}
