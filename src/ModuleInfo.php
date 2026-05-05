<?php

declare(strict_types=1);

namespace Jmaciel02\FrameworkModuleNotifications;

final class ModuleInfo
{
    public function name(): string
    {
        return 'jmaciel02/framework-module-notifications';
    }

    public function version(): string
    {
        return '0.1.3';
    }

    public function description(): string
    {
        return 'Módulo de notificações para o framework modular';
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name(),
            'version' => $this->version(),
            'description' => $this->description(),
        ];
    }
}

