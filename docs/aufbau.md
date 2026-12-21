# Aufbau

```text
.ddev/                 DDEV, Caddy-Image und Caddyfile für die Entwicklung
Caddyfile              Caddy-Konfiguration für einen eigenen Host
data/storage/content   Seiten und Übersetzungen
data/storage/languages Sprachdefinitionen und Oberflächentexte
public/                Document Root, gebaute Assets unter public/dist
resources/             CSS und JavaScript vor dem Build
site/                  Blueprints, Templates, Snippets, Models, Controller
site/src/              Typisierter PHP-Code für SEO, Sitemap und Discovery-Routen
docs/                  Entscheidungen und Befunde
```

## Entwicklung

1. `ddev start`
2. `ddev composer install`
3. `ddev npm install`
4. `ddev npm run build`

Vite im Entwicklungsmodus:

```bash
ddev npm run dev
```

Solange Vite läuft, schreibt das Plugin eine `.dev`-Datei. Kirby lädt CSS und JavaScript dann vom Vite-Server. Die Datei gehört nicht ins Repository.

## Produktion

Document Root ist `public`. Caddy braucht PHP-FPM. `SITE_ADDRESS`, `DOCUMENT_ROOT` und `PHP_FPM` passen die mitgelieferte `Caddyfile` an den Host an.

Vor dem Ausliefern:

```bash
composer install --no-dev
npm ci
npm run build
```

`vendor`, `node_modules`, `public/dist` und Kirby-Laufzeitdaten bleiben außerhalb von Git. Nach dem Klonen sind Composer- und npm-Installation nötig.

## Panel

`/panel` öffnet das Kirby-Panel. Konten liegen in `data/storage/accounts` und werden nicht committed.
