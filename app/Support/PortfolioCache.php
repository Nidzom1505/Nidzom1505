<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

class PortfolioCache
{
    public const TTL = 600; // 10 minutes

    public const DASHBOARD = 'portfolio.dashboard';
    public const ABOUT = 'portfolio.about';
    public const PROJECTS_ALL = 'portfolio.projects.all';
    public const PROJECTS_CATEGORIES = 'portfolio.projects.categories';
    public const ADMIN_DASHBOARD = 'portfolio.admin.dashboard';

    public static function clear(): void
    {
        Cache::forget(self::DASHBOARD);
        Cache::forget(self::ABOUT);
        Cache::forget(self::PROJECTS_ALL);
        Cache::forget(self::PROJECTS_CATEGORIES);
        Cache::forget(self::ADMIN_DASHBOARD);
    }
}
