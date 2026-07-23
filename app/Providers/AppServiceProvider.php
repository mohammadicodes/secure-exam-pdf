<?php

namespace App\Providers;

use App\Contracts\PageRasterizer;
use App\Services\BrowserPageRasterizer;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PageRasterizer::class, BrowserPageRasterizer::class);
    }

    public function boot(): void
    {
        RateLimiter::for('uploads', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));
        RateLimiter::for('downloads', fn (Request $request) => Limit::perMinute(10)->by($request->ip()));
    }
}
