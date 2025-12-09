<?php

namespace App\Http\Controllers;

use Vedmant\FeedReader\FeedReader;

class NuVideoController extends Controller
{
    public function __invoke(FeedReader $feedReader, int $number)
    {
        $feed = $feedReader->read('https://www.nu.nl/rss/video/nieuwsvideos.rss');
        $enclose = $feed->get_item($number)?->get_enclosure();

        if ($feed->error !== null || $enclose === null) {
            return view('404-news');
        }

        return response()->json([
            'duration' => $enclose->get_length(),
            'url' => $enclose->get_link(),
        ]);
    }
}
