# SEO, Performance und Barrierearmut

## SEO

Jede HTML-Seite setzt Titel, Beschreibung, Canonical und `hreflang` inklusive `x-default`. Open Graph und eine Twitter-Summary ergänzen die Vorschau.

`sitemap.xml` listet veröffentlichte Seiten in beiden Sprachen und wiederholt die Alternativen. `lastmod` kommt vom Änderungszeitpunkt der Seite.

`robots.txt` erlaubt die Seite, sperrt `/panel` und nennt die Sitemap.

`llms.txt` fasst Titel, Beschreibung und die Seiten beider Sprachen zusammen.

JSON-LD liegt im `head`.

## Performance

Caddy komprimiert mit zstd und gzip. Gebaute Dateien unter `/dist/assets/` bekommen ein langes, unveränderliches Cache-Header.

Vite schreibt gehashte Dateinamen. Das Frontend besteht aus einem CSS-Bundle und einem JavaScript-Bundle. Systemschriften vermeiden einen Font-Download.

Kirby-Thumbnails sind auf WebP und GD eingestellt. Die Demo zeigt derzeit keine Inhaltsbilder.

## Barrierearmut

Die Seite hat einen Sprunglink, Landmarken, eine sichtbare Fokuskontur und `lang` am `html`-Element. Die Sprachumschaltung nennt den Sprachnamen.

Auf schmalen Bildschirmen öffnet Alpine das Menü. Der Button meldet `aria-expanded`, Escape schließt das Menü, und der Fokus bleibt im Menü, solange es offen ist. Ohne JavaScript bleibt der Inhalt über die Links der Seite erreichbar. Die breite Navigation ist ohne JavaScript sichtbar.

`prefers-reduced-motion` schaltet weiche Scrollbewegungen und Übergänge ab.

Kontrast: Text `#1c1915` und Links `#0b4f8a` auf `#f6f1e7`.
