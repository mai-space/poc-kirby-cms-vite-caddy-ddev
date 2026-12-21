# Aufbau

```text
.ddev/                 DDEV, Caddy-Image und Caddyfile für die Entwicklung
Caddyfile              Caddy-Konfiguration für einen eigenen Host
caddy/kirby.caddy      Gemeinsame Caddy-Regeln für DDEV und Produktion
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

Solange Vite läuft, schreibt das Plugin eine `.dev`-Datei. Kirby lädt CSS und JavaScript dann vom Vite-Server. Die Datei gehört nicht ins Repository. Bleibt sie nach einem harten Abbruch liegen, entfernt `ddev restart` sie.

## Produktion

Document Root ist `public`. Caddy braucht PHP-FPM. `SITE_ADDRESS`, `DOCUMENT_ROOT` und `PHP_FPM` passen die mitgelieferte `Caddyfile` an den Host an. Sie importiert `caddy/kirby.caddy`, beide Dateien gehören also zusammen auf den Server.

Mit `SITE_ADDRESS=example.com` holt Caddy das Zertifikat selbst und leitet HTTP auf HTTPS um. Beendet ein vorgeschalteter Proxy TLS, dann `SITE_ADDRESS=http://example.com` setzen und PHP-FPM die Variable `KIRBY_URL=https://example.com` mitgeben. PHP-FPM reicht Umgebungsvariablen nur weiter, wenn sie im Pool per `env[KIRBY_URL]` gesetzt sind oder `clear_env = no` gilt.

Vor dem Ausliefern:

```bash
composer install --no-dev
npm ci
npm run build
```

Vite und Tailwind sind `devDependencies`. `npm ci` darf beim Build deshalb nicht mit `--omit=dev` oder `NODE_ENV=production` laufen.

`vendor`, `node_modules`, `public/dist` und Kirby-Laufzeitdaten bleiben außerhalb von Git. Nach dem Klonen sind Composer- und npm-Installation nötig.

## Panel

`/panel` öffnet das Kirby-Panel. Konten liegen in `data/storage/accounts` und werden nicht committed.

Auf `*.ddev.site` erlaubt Kirby die Einrichtung des ersten Kontos von selbst. Auf einem öffentlichen Server ist sie gesperrt, sonst könnte der erste Besucher das Admin-Konto anlegen. Dort das Konto vorab lokal anlegen und `data/storage/accounts` übertragen, oder `panel.install` nur für die Einrichtung einschalten.
