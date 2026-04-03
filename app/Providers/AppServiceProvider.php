<?php

namespace App\Providers;

use App\Contracts\CvScreenerInterface;
use App\Services\KeywordCvScreener;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CvScreenerInterface::class, KeywordCvScreener::class);
    }

    public function boot(): void
    {
        //
    }
}
