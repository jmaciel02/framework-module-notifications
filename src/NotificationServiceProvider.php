<?php

declare(strict_types=1);

namespace Jmaciel02\FrameworkModuleNotifications;

use App\Core\Router;
use App\Providers\ServiceProvider;

final class NotificationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->container->singleton(ModuleInfo::class, function () {
            return new ModuleInfo();
        });
    }

    public function boot(): void
    {
        $router = $this->container->get(Router::class);
        $routesFile = dirname(__DIR__) . '/routes/web.php';

        if (is_file($routesFile)) {
            require $routesFile;
        }
    }
}
