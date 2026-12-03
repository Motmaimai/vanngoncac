<?php

namespace App\Providers;

use App\Models\Author;
use App\Models\Character;
use App\Models\Quote;
use App\Models\QuoteImage;
use App\Models\SiteSetting;
use App\Models\Topic;
use App\Models\Work;
use App\Observers\ArtworkObserver;
use App\Observers\QuoteImageObserver;
use App\Policies\LibraryPolicy;
use App\Policies\QuotePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped('library.settings', fn () => SiteSetting::current());
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        foreach ([Author::class, Character::class, QuoteImage::class, SiteSetting::class, Topic::class, Work::class] as $model) {
            Gate::policy($model, LibraryPolicy::class);
        }
        Gate::policy(Quote::class, QuotePolicy::class);
        QuoteImage::observe(QuoteImageObserver::class);
        foreach ([Author::class, Character::class, Work::class, Topic::class, SiteSetting::class] as $model) {
            $model::observe(ArtworkObserver::class);
        }
    }
}
