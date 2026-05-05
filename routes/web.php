<?php

declare(strict_types=1);

$router->group([
    'prefix' => 'notifications',
    'name' => 'notifications',
], function ($router) {
    $router->get('/', \Jmaciel02\FrameworkModuleNotifications\Controllers\NotificationController::class . '@index', [
        'name' => 'index',
    ]);

    $router->get('/channel/{channel:s}', \Jmaciel02\FrameworkModuleNotifications\Controllers\NotificationController::class . '@channel', [
        'name' => 'channel',
    ]);
});
