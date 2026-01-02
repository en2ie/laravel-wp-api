<?php namespace Threesquared\LaravelWpApi;

use Illuminate\Support\ServiceProvider;

class LaravelWpApiServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application events.
     *
     * @return void
     */
    public function boot()
    {
        $this->publishes([
            __DIR__.'/../../config/config.php' => config_path('wp-api.php'),
        ]);
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(WpApi::class, function ($app) {
            return new WpApi(
                $this->app['config']->get('wp-api.endpoint'),
                $this->app['config']->get('wp-api.auth')
            );
        });
    }
}
