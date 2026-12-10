<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);

        // 強制網址為 https（與 ainews 相同做法：站台經 Cloudflare 以 https 對外，
        // 但 origin 是 http，否則 url()/asset() 會產生 http 連結，sitemap 與 og:url 皆受影響）
        // 以 APP_URL 判斷而不用 APP_ENV：本站 .env 的 APP_ENV 誤設為 local，APP_URL 才是準的
        if (str_starts_with(config('app.url', ''), 'https://')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }
    }
}
