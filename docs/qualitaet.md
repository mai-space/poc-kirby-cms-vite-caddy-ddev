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

Der erste Befehl ist ein Dry-Run. Das Kirby-6-Set von `getkirby/rector` bleibt ungenutzt, solange es eine Klasse verlangt, die Rector 2.9.7 nicht mitliefert.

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
