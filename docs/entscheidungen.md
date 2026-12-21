# Entscheidungen

Der Auftrag ließ die Detailentscheidungen offen. Diese Punkte sind gesetzt und hier begründet.

## Kirby 6 und Composerkit

Aktuell ist Kirby 6.0.3. Das Composerkit liefert Composer, das Public-Folder-Setup und den Datenordner `data/`. Inhalt liegt deshalb in `data/storage/content`, Sprachen in `data/storage/languages`.

PHP ist in DDEV auf 8.4 festgelegt, Node.js auf 24 (LTS). Kirby 6 unterstützt 8.3 bis 8.6. Der Host dieser Arbeitsumgebung hatte PHP 8.3; beides bleibt innerhalb der Vorgabe von Kirby 6.

## Caddy statt des DDEV-Standardservers

DDEV bietet `nginx-fpm`, `apache-fpm` und `generic`. Caddy ist kein eigener `webserver_type`. Die Demo nutzt deshalb `webserver_type: generic`, startet `php-fpm` und Caddy 2.11.9 selbst und legt den Document Root auf `public`.

Die Produktionsdatei ist `Caddyfile`. Die DDEV-Datei ist `.ddev/caddy/Caddyfile`. Beide importieren dieselben Regeln aus `caddy/kirby.caddy`, damit Fehler schon in der Entwicklung auffallen. Ausgeführt wird nur `index.php`, Dotfiles sind auf jeder Ebene gesperrt. DDEV beendet TLS im Router, deshalb hört Caddy im Container auf 8080 ohne eigenes HTTPS.

PHP-FPM in DDEV lauscht auf `/run/php/php-fpm.sock`, nicht auf Port 9000.

## Vite, Tailwind und Alpine

Die Verbindung zu Kirby übernimmt `arnoson/kirby-vite` 6.0.0 mit `vite-plugin-kirby` 6.0.0. Das ist das verbreitete Plugin, kein Bestandteil des Kirby-Cores.

Zum Zeitpunkt der Demo: Vite 8.4.5, Tailwind CSS 4.3.5, Alpine.js 3.17.6, ESLint 10.17.0, Stylelint 18.2.0, PHPStan 2.4.0, Rector 2.9.7.

Tailwind CSS 4 läuft über `@tailwindcss/vite`. Alpine wird als ES-Modul importiert. Plugins gibt es keine: `collapse` war ungenutzt, und das Menü ist kein modaler Dialog, braucht also keine Fokusfalle aus `focus`. Das Bundle schrumpft dadurch von 80 auf 54 kB (gzip 27 auf 19 kB). Der Alpine-Kern selbst ist eine Laufzeit und wird nicht in einzelne Direktiven zerlegt.

Schriften kommen aus dem System. Es gibt keinen zusätzlichen Font-Request.

## Sprachen

Deutsch ist Standardsprache und liegt unter `/`. Englisch liegt unter `/en`. Die automatische Spracherkennung bleibt aus, damit eine Adresse die Sprache dieser Adresse zeigt.

## Routen

`robots.txt`, `llms.txt`, `/.well-known/security.txt` und `/.well-known/change-password` sind Kirby-Routen. `sitemap.xml` wird aus den Seiten und beiden Sprachen erzeugt und enthält `hreflang`-Alternativen.

## Strukturierte Daten

JSON-LD beschreibt `WebSite`, `Organization` und `BreadcrumbList`. Journal und Beiträge ergänzen `Blog` und `BlogPosting`.

## Qualität

PHPStan läuft mit `level: max`, derzeit Level 10. Geprüft werden Einstieg, Konfiguration, `site/src`, Models und Controller. Templates und Snippets bleiben draußen, weil Kirby dort Feldmethoden über `__call` bereitstellt und PHPStan diese Aufrufe auf dem höchsten Level nicht als echte Methoden sieht.

Anwendungscode liest Felder deshalb über `content()->get('feld')`. Das ist eine echte Methode und liefert ein `Field`.

Rector nutzt PHP 8.3, Dead Code, Code Quality und Typdeklarationen. `getkirby/rector` ist nicht installiert, weil sein Kirby-6-Set mit Rector 2.9.7 abbricht. Siehe Befunde.
