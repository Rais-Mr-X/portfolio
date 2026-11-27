<?php

namespace App\Providers;

use App\Support\PresencePublique;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        Model::preventLazyLoading(! app()->isProduction());
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('connexion', fn (Request $requete): Limit => Limit::perMinute(5)->by('connexion|'.$requete->ip()));
        RateLimiter::for('verification', fn (Request $requete): Limit => Limit::perMinute(8)->by('verification|'.$requete->ip()));
        RateLimiter::for('navigation', fn (Request $requete): Limit => Limit::perMinute(config('portfolio.securite.requetes_par_minute', 120))->by((string) $requete->ip()));

        View::composer(['components.site.mise-en-page', 'components.appel-contact', 'public.*'], function ($vue): void {
            $vue->with(PresencePublique::donnees());
        });
    }
}
