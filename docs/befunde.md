# Befunde

## DDEV spricht Caddy nicht von Haus aus

Die Kirby-Anleitung für DDEV geht von Nginx oder Apache aus. Caddy lässt sich über den generischen Webserver betreiben. Dafür müssen `php-fpm` und Caddy als `web_extra_daemons` laufen. Der Router von DDEV erwartet den Dienst auf dem zusätzlich freigegebenen Container-Port 8080.

## PHP-FPM-Socket

Im DDEV-Webcontainer lauscht PHP-FPM auf `/run/php/php-fpm.sock`. Eine FastCGI-Adresse `127.0.0.1:9000` wird abgelehnt.

## Caddy-Snippets und Matcher

Ein Caddy-Snippet mit benanntem Matcher darf im selben Site-Block nicht zweimal importiert werden. `caddy/kirby.caddy` wird je Site-Block genau einmal importiert.

## `auto_https off` schaltet kein HTTP ein

Eine Adresse wie `localhost` oder `example.com` bleibt auch mit `auto_https off` auf Port 443, nur ohne Zertifikat. Jede Verbindung scheitert dann am TLS-Handshake, Port 80 ist zu. Klartext-HTTP braucht `http://` in der Adresse.

## Kirby hinter dem DDEV-Router

Der Router beendet TLS, Kirby sieht nur HTTP und erzeugt `http://`-Adressen für Assets, Canonical und Sitemap. Auf der HTTPS-Seite blockiert der Browser CSS und JavaScript als Mixed Content. `site/config/config.php` setzt `url` deshalb aus `KIRBY_URL` oder `DDEV_PRIMARY_URL`.

## Kirby und `date.handler = intl`

Mit `intl` wertet Kirby Formatangaben als ICU-Muster, `modified('c')` liefert dann keine ISO-Zeit. Die Option ist nicht gesetzt: Das einzige lokalisierte Datum formatiert `ArticlePage` direkt mit `IntlDateFormatter`.

## `getkirby/rector` 1.0.0 und Rector 2.9.7

Das Kirby-6-Set importiert `Rector\Renaming\ValueObject\RenameStaticMethod`. Diese Klasse fehlt in Rector 2.9.7. Rector bricht ab, sobald das Set geladen wird. Die Demo nutzt Rector für PHP-Regeln und installiert `getkirby/rector` nicht.

## Routen und First-Class-Callables

Rector möchte eine Closure in `routes.php` durch `Discovery::changePassword(...)` ersetzen. Kirby kann einer Route zusätzliche Argumente übergeben. Eine Methode ohne Parameter endet dann mit einem Serverfehler. Die Regel ist für `routes.php` ausgeschaltet.

## Vite und der Public-Ordner

`public/dist` liegt innerhalb von Kirbys Document Root. Vite warnt, wenn `outDir` und `publicDir` ineinander liegen. `publicDir` ist deshalb `false`.

## Arbeitsumgebung

In dieser Cloud-Umgebung lief Docker erst, nachdem der Daemon gestartet war. Der DDEV-Router erreichte den Webcontainer erst, nachdem die Legacy-FORWARD-Policy von `DROP` auf `ACCEPT` gesetzt wurde. Docker hatte seine Regeln in nftables geschrieben, während die Legacy-Tabelle weiter galt. Das ist ein Befund dieser Umgebung, keine Voraussetzung des Projekts auf einem normalen Rechner.

Der erste Start von DDEV brauchte außerdem Docker Buildx, Version 0.17 oder neuer.
