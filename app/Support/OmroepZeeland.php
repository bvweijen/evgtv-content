<?php

namespace App\Support;

use App\Models\Post;
use Illuminate\Support\Facades\Date;
use Vedmant\FeedReader\FeedReader;

class OmroepZeeland
{
    public function __construct(
        private FeedReader $feedReader,
    ) {
    }

    public function fetch(): bool
    {
        $feed = $this->feedReader->read('https://www.omroepzeeland.nl/rss/index.xml');

        if ($feed->error !== null) {
            return false;
        }

        $latestPosts = Post::query()
            ->select('guid')
            ->where('origin', 'Omroep Zeeland')
            ->latest('published_at')
            ->limit(20)
            ->get();

        foreach ($feed->get_items(0, 6) as $post) {
            if ($latestPosts->contains('guid', '=', $post->get_id())) {
                continue;
            }

            $parseUrl = parse_url($post->get_enclosure()->get_link());

            $model = new Post();
            $model->guid = $post->get_id();
            $model->title = $post->get_title();
            $model->description = $post->get_content();
            $model->categories = $post->get_categories() ?? [];
            $model->image_url = sprintf('%s://%s%s', $parseUrl['scheme'], $parseUrl['host'], $parseUrl['path']);
            $model->published_at = Date::parse($post->get_date());
            $model->url = $post->get_link();
            $model->origin = 'Omroep Zeeland';
            $model->save();
        }

        return true;
    }
}
