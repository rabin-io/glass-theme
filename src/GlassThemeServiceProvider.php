<?php

namespace RabinIo\GlassTheme;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use RabinIo\GlassTheme\Console\InstallCommand;
use RabinIo\GlassTheme\Console\UninstallCommand;

class GlassThemeServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if (file_exists(resource_path('views/components/glass'))) {
            Blade::anonymousComponentPath(resource_path('views/components'), null);
        }

        Blade::anonymousComponentPath(__DIR__.'/../resources/views/components', null);

        if ($this->app->runningInConsole()) {
            $this->commands([
                InstallCommand::class,
                UninstallCommand::class,
            ]);
        }
    }
}
