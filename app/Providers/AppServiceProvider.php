<?php

namespace App\Providers;

use App\Models\Market\Market;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Pusher\Pusher;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        $this->app->singleton(Pusher::class,function($app){
            $app_id = env('PUSHER_APP_ID');
            $app_key = env('PUSHER_APP_KEY');
            $app_secret = env('PUSHER_APP_SECRET');
            $app_cluster = env('PUSHER_APP_CLUSTER');

            $pusher = new Pusher($app_key, $app_secret, $app_id, ['cluster' => $app_cluster]);
            return $pusher;
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        $market = Market::where('slug',"sai-market")->first();
        View::share('market', $market);
    }
}
