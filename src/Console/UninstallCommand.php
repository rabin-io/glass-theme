<?php

namespace RabinIo\GlassTheme\Console;

use Illuminate\Console\Command;

class UninstallCommand extends Command
{
    protected $signature = 'glass:uninstall';

    protected $description = 'Remove Glass Theme assets from your application';

    public function handle(): int
    {
        $cssPath = resource_path('css/app.css');

        if (! file_exists($cssPath)) {
            $this->error('Could not find resources/css/app.css');

            return self::FAILURE;
        }

        $contents = file_get_contents($cssPath);
        $modified = false;

        $lines = explode("\n", $contents);
        $filtered = [];

        foreach ($lines as $line) {
            if (str_contains($line, 'rabin-io/glass-theme')) {
                $modified = true;

                continue;
            }

            $filtered[] = $line;
        }

        if ($modified) {
            file_put_contents($cssPath, implode("\n", $filtered));
            $this->components->info('Glass Theme references removed from app.css.');
        } else {
            $this->components->warn('No Glass Theme references found in app.css — nothing to remove.');
        }

        $this->components->info('Glass Theme uninstalled successfully.');

        return self::SUCCESS;
    }
}
