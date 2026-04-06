<?php

namespace App\Providers;

use App\Repositories\AnalyticsRepository;
use App\Repositories\Interfaces\AnalyticsRepositoryInterface;
use App\Repositories\AreaRepository;
use App\Repositories\Interfaces\AreaRepositoryInterface;
use App\Repositories\ChangelogRepository;
use App\Repositories\Interfaces\ChangelogRepositoryInterface;
use App\Repositories\DashboardRepository;
use App\Repositories\Interfaces\DashboardRepositoryInterface;
use App\Repositories\DocumentRepository;
use App\Repositories\Interfaces\DocumentRepositoryInterface;
use App\Repositories\ProcessRepository;
use App\Repositories\Interfaces\ProcessRepositoryInterface;
use App\Repositories\ResponsibleRepository;
use App\Repositories\Interfaces\ResponsibleRepositoryInterface;
use App\Repositories\ToolRepository;
use App\Repositories\Interfaces\ToolRepositoryInterface;
use App\Services\AnalyticsService;
use App\Services\AreaService;
use App\Services\ChangelogService;
use App\Services\DashboardService;
use App\Services\DocumentService;
use App\Services\ProcessService;
use App\Services\ResponsibleService;
use App\Services\ToolService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // ── Repositories ──────────────────────────────────────
        $this->app->bind(AreaRepositoryInterface::class, AreaRepository::class);
        $this->app->bind(ProcessRepositoryInterface::class, ProcessRepository::class);
        $this->app->bind(ToolRepositoryInterface::class, ToolRepository::class);
        $this->app->bind(ResponsibleRepositoryInterface::class, ResponsibleRepository::class);
        $this->app->bind(DocumentRepositoryInterface::class, DocumentRepository::class);
        $this->app->bind(DashboardRepositoryInterface::class, DashboardRepository::class);
        $this->app->bind(AnalyticsRepositoryInterface::class, AnalyticsRepository::class);
        $this->app->bind(ChangelogRepositoryInterface::class, ChangelogRepository::class);

        // ── Services ──────────────────────────────────────────
        $this->app->singleton(AreaService::class, fn ($app) =>
            new AreaService($app->make(AreaRepositoryInterface::class))
        );

        $this->app->singleton(ProcessService::class, fn ($app) =>
            new ProcessService($app->make(ProcessRepositoryInterface::class))
        );

        $this->app->singleton(ToolService::class, fn ($app) =>
            new ToolService($app->make(ToolRepositoryInterface::class))
        );

        $this->app->singleton(ResponsibleService::class, fn ($app) =>
            new ResponsibleService($app->make(ResponsibleRepositoryInterface::class))
        );

        $this->app->singleton(DocumentService::class, fn ($app) =>
            new DocumentService($app->make(DocumentRepositoryInterface::class))
        );

        $this->app->singleton(DashboardService::class, fn ($app) =>
            new DashboardService($app->make(DashboardRepositoryInterface::class))
        );

        $this->app->singleton(AnalyticsService::class, fn ($app) =>
            new AnalyticsService($app->make(AnalyticsRepositoryInterface::class))
        );

        $this->app->singleton(ChangelogService::class, fn ($app) =>
            new ChangelogService($app->make(ChangelogRepositoryInterface::class))
        );
    }

    public function boot(): void
    {
        //
    }
}
