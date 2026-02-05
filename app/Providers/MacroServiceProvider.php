<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

final class MacroServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        URL::macro('getAppUrl', function (string $path = ''): string {
            return url('app/'.ltrim($path, '/'));
        });

        URL::macro('getPublicUrl', function (string $path = ''): string {
            return url($path);
        });
    }
}
