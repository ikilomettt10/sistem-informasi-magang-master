<?php

namespace App\Providers;

use App\Services\NotificationBadgeService;
use App\Services\MailSettingsService;
use App\Support\AdminNavigation;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);

        // Shared hosting under /~username needs a fixed root URL
        if ($root = config('app.url')) {
            URL::forceRootUrl($root);
            if (str_starts_with($root, 'https://')) {
                URL::forceScheme('https');
            }
        }

        View::composer('administrator.layout.partials.side-nav', function ($view) {
            $badges = [];
            try {
                if (getInfoLogin()) {
                    $badges = app(NotificationBadgeService::class)->forCurrentRole();
                }
            } catch (\Throwable $e) {
                report($e);
                $badges = [];
            }

            $view->with('sidebarBadges', $badges);
            $view->with('sidebarMenu', AdminNavigation::items());
        });

        try {
            app(MailSettingsService::class)->applyToMailConfig();
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
