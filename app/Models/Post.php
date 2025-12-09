<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * App\Models\Post
 *
 * @property int $id
 * @property string $guid
 * @property string $title
 * @property string $description
 * @property string $url
 * @property string|null $image_url
 * @property string $origin
 * @property array $categories
 * @property \Illuminate\Support\Carbon|null $published_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Post newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Post newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Post query()
 * @mixin \Eloquent
 */
class Post extends Model
{
    protected $casts = [
        'categories' => 'array',
        'published_at' => 'datetime',
    ];

    public function biggerImage(): string
    {
        $pattern = '/(https:\/\/.+.nu.nl\/m\/[^\/_]+)_[^\/_]+\/\d+\/\d+\/\d+\/\d+\/(.+)/';

        return preg_replace($pattern, '$1_wd854/$2', $this->image_url);
    }

    public function intro(): string
    {
        $text = str_replace(["\r", "\n"], "", $this->description);
        $strings = explode('<br><br><br><br>', $text);

        if (count($strings) > 1) {
            $text = $strings[0] . ' [....]';
        }

        return Str::words(strip_tags($text), 100, ' [....]');
    }
}
