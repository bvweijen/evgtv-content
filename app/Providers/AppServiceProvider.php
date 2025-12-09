<?php

namespace App\Providers;

use App\API\SportMonks;
use App\API\KnvbDatacentre;
use App\Support\NuRss;
use Illuminate\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use Vedmant\FeedReader\FeedReader;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        $this->app->bind(SportMonks::class, fn (Application $app) => new SportMonks(
            config('services.sport_monks.base_uri'),
            config('services.sport_monks.token'),
        ));

        $this->app->bind(KnvbDatacentre::class, fn (Application $app) => new KnvbDatacentre(
            config('services.knvb_datacentre.base_uri'),
        ));

        $this->app->bind(NuRss::class, fn (Application $app) => new NuRss(
            $app->make(FeedReader::class))
        );
    }
}
