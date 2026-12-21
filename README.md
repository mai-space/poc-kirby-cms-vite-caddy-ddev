# Kirby, Vite, Caddy und DDEV

Demo-Projekt mit Kirby CMS 6, DDEV, Caddy und einem Vite-Frontend aus Tailwind CSS und Alpine.js.

Die Seite heißt Nordlicht. Sie hat ein Journal, Deutsch und Englisch, `robots.txt`, `llms.txt`, `/.well-known/security.txt` und eine dynamische `sitemap.xml`.

## Voraussetzungen

- DDEV und Docker
- Für den Produktionsbetrieb: Caddy und PHP-FPM

Kirby darf lokal ohne Lizenz laufen. Für eine öffentliche Installation braucht es eine Kirby-Lizenz.

## Start

```bash
ddev start
ddev composer install
ddev npm install
ddev npm run build
```

Die Seite liegt danach unter `https://kirby-vite-caddy.ddev.site`.

Für Hot Reload:

```bash
ddev npm run dev
```

Das Panel liegt unter `/panel`. Beim ersten Aufruf legt Kirby ein Konto an.

## Qualität

```bash
ddev composer phpstan
ddev composer rector
ddev npm run lint
ddev npm run build
```

PHPStan läuft auf Level `max`. ESLint und Stylelint prüfen das Frontend. Rector läuft als Dry-Run.

## Dokumentation

Entscheidungen, Befunde und Grenzen stehen in [`docs/`](docs/README.md).
