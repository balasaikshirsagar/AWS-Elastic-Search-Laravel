<?php

namespace App\Providers;

use App\Console\Commands\CreateIndexCommand;
use App\Console\Commands\DropIndexCommand;
use App\Console\Commands\IndexStatsCommand;
use App\Console\Commands\ReIndexCommand;
use App\Console\Commands\SyncProductsCommand;
use App\Services\ElasticsearchService;
use App\Services\ProductIndexService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ElasticsearchService::class, fn() => new ElasticsearchService());

        $this->app->singleton(ProductIndexService::class,
            fn($app) => new ProductIndexService($app->make(ElasticsearchService::class))
        );
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                CreateIndexCommand::class,
                DropIndexCommand::class,
                SyncProductsCommand::class,
                ReIndexCommand::class,
                IndexStatsCommand::class,
            ]);
        }
    }
}