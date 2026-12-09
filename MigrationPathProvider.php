<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class MigrationPathProvider extends ServiceProvider
{
    public function boot(): void
    {
        $paths = glob(database_path('migrations/*'), GLOB_ONLYDIR) ?: [];
        foreach ($paths as $path) {
            $this->loadMigrationsFrom($path);
        }
    }
}
