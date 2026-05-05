<?php

declare(strict_types=1);

namespace Jmaciel02\FrameworkModuleNotifications\Controllers;

use Jmaciel02\FrameworkModuleNotifications\ModuleInfo;

final class NotificationController
{
    public function index(): string
    {
        $info = new ModuleInfo();

        return $this->renderPage(
            'Notificações',
            'Página de demonstração do módulo de notificações, carregado como pacote independente.',
            [
                'Pacote' => $info->name(),
                'Versão' => $info->version(),
                'Endpoint principal' => '/notifications',
                'Endpoint de canal' => '/notifications/channel/{channel}',
                'Validação' => 'Resolve controller namespaced e parâmetros de rota simples.',
            ],
            [
                'Testar canal e-mail' => '/notifications/channel/email',
                'Testar canal SMS' => '/notifications/channel/sms',
                'Testar canal push' => '/notifications/channel/push',
            ]
        );
    }

    public function channel(string $channel): string
    {
        $info = new ModuleInfo();
        $safeChannel = htmlspecialchars($channel, ENT_QUOTES, 'UTF-8');

        return $this->renderPage(
            'Canal de Notificação',
            'A página valida o endpoint dinâmico do módulo e mostra o canal recebido.',
            [
                'Pacote' => $info->name(),
                'Versão' => $info->version(),
                'Canal recebido' => $safeChannel,
                'Status' => 'Canal de demonstração carregado corretamente.',
                'Formato validado' => 'Route pattern /channel/{channel:s}',
            ],
            [
                'Voltar para o índice de notificações' => '/notifications',
            ]
        );
    }

    /**
     * @param array<string, string> $facts
     * @param array<string, string> $links
     */
    private function renderPage(string $title, string $lead, array $facts, array $links = []): string
    {
        $titleHtml = $this->escape($title);
        $leadHtml = $this->escape($lead);
        $factsHtml = '';
        foreach ($facts as $label => $value) {
            $factsHtml .= sprintf(
                '<li><strong>%s</strong> %s</li>',
                $this->escape($label),
                $this->escape($value)
            );
        }

        $linksHtml = '';
        foreach ($links as $label => $href) {
            $linksHtml .= sprintf(
                '<a href="%s">%s</a>',
                $this->escape($href),
                $this->escape($label)
            );
        }

        return <<<HTML
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$titleHtml}</title>
    <style>
        :root { color-scheme: light; }
        body { font-family: Arial, sans-serif; margin: 0; background: linear-gradient(180deg, #f8fafc 0%, #ecfeff 100%); color: #1f2937; }
        main { max-width: 900px; margin: 0 auto; padding: 48px 24px; }
        .card { background: #fff; border-radius: 18px; padding: 32px; box-shadow: 0 14px 40px rgba(15, 23, 42, 0.08); }
        .eyebrow { text-transform: uppercase; letter-spacing: .12em; font-size: .78rem; color: #6b7280; margin: 0 0 12px; }
        h1 { margin: 0 0 12px; font-size: clamp(2rem, 5vw, 3rem); }
        p { line-height: 1.7; color: #374151; }
        ul { padding-left: 20px; line-height: 1.8; }
        .links { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 28px; }
        .links a { text-decoration: none; background: #0f766e; color: #fff; padding: 12px 16px; border-radius: 999px; font-weight: 700; }
        .links a:hover { background: #115e59; }
        .badge { display: inline-flex; align-items: center; gap: 8px; background: #ccfbf1; color: #0f766e; border-radius: 999px; padding: 8px 12px; font-size: .9rem; font-weight: 700; }
    </style>
</head>
<body>
<main>
    <section class="card">
        <p class="eyebrow">Framework Module Notifications</p>
        <h1>{$titleHtml}</h1>
        <p>{$leadHtml}</p>
        <div class="badge">Canal namespaced carregado com sucesso</div>
        <h2>Checklist de validação</h2>
        <ul>
            {$factsHtml}
        </ul>
        <div class="links">
            {$linksHtml}
        </div>
    </section>
</main>
</body>
</html>
HTML;
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
