# Framework Module Notifications

Esqueleto inicial do módulo de notificações.

## Conteúdo

- `src/NotificationServiceProvider.php`
- `routes/web.php`
- `migrations/`

## Objetivo

Este pacote concentra notificações transacionais e assíncronas fora do projeto consumidor para permitir reaproveitamento em múltiplos produtos.

## Integração

1. Instale o pacote no projeto consumidor.
2. Registre o provider do módulo no bootstrap da aplicação.
3. Complete os canais de entrega, filas e persistência conforme a necessidade do projeto.
