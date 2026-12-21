# Befunde

## DDEV spricht Caddy nicht von Haus aus

Die Kirby-Anleitung für DDEV geht von Nginx oder Apache aus. Caddy lässt sich über den generischen Webserver betreiben. Dafür müssen `php-fpm` und Caddy als `web_extra_daemons` laufen. Der Router von DDEV erwartet den Dienst auf dem zusätzlich freigegebenen Container-Port 8080.

## PHP-FPM-Socket

Im DDEV-Webcontainer lauscht PHP-FPM auf `/run/php/php-fpm.sock`. Eine FastCGI-Adresse `127.0.0.1:9000` wird abgelehnt.

## Caddy-Snippets und Matcher

Ein Caddy-Snippet, das einen benannten Matcher definiert, darf nicht zweimal importiert werden. Der zweite Import bricht mit „matcher is defined more than once“. Die Produktionsdatei definiert die Matcher deshalb direkt im Site-Block.

## Kirby und `date.handler = intl`

Mit `intl` wertet Kirby Formatangaben als ICU-Muster. `modified('c')` und `modified('U')` liefern dann keine ISO-Zeit und keinen Unix-Zeitstempel. Ohne Format liefert `modified()` den Zeitstempel. Sitemap und `dateModified` nutzen diesen Weg.

## `getkirby/rector` 1.0.0 und Rector 2.9.7

Das Kirby-6-Set importiert `Rector\Renaming\ValueObject\RenameStaticMethod`. Diese Klasse fehlt in Rector 2.9.7. Rector bricht ab, sobald das Set geladen wird. Die Demo behält Rector für PHP-Regeln und lädt das Kirby-Set nicht.

## Routen und First-Class-Callables

Rector möchte eine Closure in `routes.php` durch `Discovery::changePassword(...)` ersetzen. Kirby kann einer Route zusätzliche Argumente übergeben. Eine Methode ohne Parameter endet dann mit einem Serverfehler. Die Regel ist für `routes.php` ausgeschaltet.

## Vite und der Public-Ordner

`public/dist` liegt innerhalb von Kirbys Document Root. Vite warnt, wenn `outDir` und `publicDir` ineinander liegen. `publicDir` ist deshalb `false`.

## Arbeitsumgebung

In dieser Cloud-Umgebung lief Docker erst, nachdem der Daemon gestartet war. Der DDEV-Router erreichte den Webcontainer erst, nachdem die Legacy-FORWARD-Policy von `DROP` auf `ACCEPT` gesetzt wurde. Docker hatte seine Regeln in nftables geschrieben, während die Legacy-Tabelle weiter galt. Das ist ein Befund dieser Umgebung, keine Voraussetzung des Projekts auf einem normalen Rechner.

Der erste Start von DDEV brauchte außerdem Docker Buildx, Version 0.17 oder neuer.
