<?php

namespace RabinIo\GlassTheme\Tests;

use Orchestra\Testbench\TestCase as BaseTestCase;
use RabinIo\GlassTheme\GlassThemeServiceProvider;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            GlassThemeServiceProvider::class,
        ];
    }
}
