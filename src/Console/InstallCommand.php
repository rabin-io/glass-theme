<?php

namespace RabinIo\GlassTheme\Console;

use Illuminate\Console\Command;

class InstallCommand extends Command
{
    protected $signature = 'glass:install';

    protected $description = 'Install Glass Theme assets into your application';

    private const SOURCE_LINE = "@source '../../vendor/rabin-io/glass-theme/resources/views/**/*.blade.php';";

    private const IMPORT_LINE = "@import '../../vendor/rabin-io/glass-theme/resources/css/glass.css';";

    public function handle(): int
    {
        $cssPath = resource_path('css/app.css');

        if (! file_exists($cssPath)) {
            $this->error('Could not find resources/css/app.css');

            return self::FAILURE;
        }

        $contents = file_get_contents($cssPath);
        $modified = false;

        if (! str_contains($contents, self::SOURCE_LINE)) {
            $contents = $this->insertAfterLastSource($contents, self::SOURCE_LINE);
            $modified = true;
            $this->components->info('Added @source directive for Glass Theme components.');
        } else {
            $this->components->warn('@source directive already exists — skipping.');
        }

        if (! str_contains($contents, self::IMPORT_LINE)) {
            $contents = rtrim($contents)."\n".self::IMPORT_LINE."\n";
            $modified = true;
            $this->components->info('Added @import for Glass Theme CSS.');
        } else {
            $this->components->warn('@import directive already exists — skipping.');
        }

        if ($modified) {
            file_put_contents($cssPath, $contents);
        }

        $this->components->info('Glass Theme installed successfully.');

        return self::SUCCESS;
    }

    private function insertAfterLastSource(string $contents, string $line): string
    {
        $lines = explode("\n", $contents);
        $lastSourceIndex = -1;

        foreach ($lines as $i => $l) {
            if (str_starts_with(trim($l), '@source ')) {
                $lastSourceIndex = $i;
            }
        }

        if ($lastSourceIndex >= 0) {
            array_splice($lines, $lastSourceIndex + 1, 0, $line);
        } else {
            array_unshift($lines, $line);
        }

        return implode("\n", $lines);
    }
}
