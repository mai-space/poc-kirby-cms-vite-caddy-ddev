# Qualität

## PHPStan

```bash
composer phpstan
```

Konfiguration: `phpstan.neon`. Level `max`. Bootstrap lädt den Composer-Autoloader.

Nicht geprüft werden Templates, Snippets und das generierte `site/config/vite.config.php`.

## Rector

```bash
composer rector
composer rector:fix
```

Der erste Befehl ist ein Dry-Run. `getkirby/rector` fehlt bewusst, solange sein Kirby-6-Set eine Klasse verlangt, die Rector 2.9.7 nicht mitliefert.

## ESLint und Stylelint

```bash
npm run lint
```

ESLint prüft die Frontend-JavaScript-Dateien. Stylelint prüft `resources/**/*.css` und kennt die Tailwind-4-Direktiven `@theme` und `@source`.

## Build

```bash
npm run build
```

Der Build schreibt `public/dist` und aktualisiert `site/config/vite.config.php`.

## CI

`.github/workflows/ci.yml` läuft bei jedem Push auf `main` und bei Pull Requests:

- PHPStan und Rector mit PHP 8.4
- ESLint und Stylelint mit Node.js 24
- Smoke-Test: baut die Seite und startet sie mit der Produktions-`Caddyfile` und PHP-FPM

Der Smoke-Test prüft Seiten, gesperrte Dateien, Canonical und Cache-Header. Er läuft auch gegen eine beliebige andere laufende Instanz, solange sie dieses Arbeitsverzeichnis ausliefert:

```bash
tests/smoke.sh https://localhost
```

DDEV selbst startet die CI nicht. Sie prüft nur, ob dessen Caddyfile gültig ist.
