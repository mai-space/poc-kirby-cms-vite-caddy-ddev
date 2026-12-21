import { defineConfig } from 'vite'
import tailwindcss from '@tailwindcss/vite'
import kirby from 'vite-plugin-kirby'

export default defineConfig(({ command }) => ({
  base: command === 'serve' ? '/' : '/dist/',
  // The web server already serves public/. Vite must not treat it as a static asset dir.
  publicDir: false,
  build: {
    outDir: 'public/dist',
    emptyOutDir: true,
    assetsDir: 'assets',
    manifest: true,
    rollupOptions: {
      input: ['resources/js/app.js'],
    },
  },
  server: {
    host: '0.0.0.0',
    port: 5173,
    strictPort: true,
    cors: {
      origin: /^https?:\/\/([a-z0-9-]+\.)*(ddev\.site|localhost)(:\d+)?$/i,
    },
    origin: process.env.DDEV_PRIMARY_URL_WITHOUT_PORT
      ? `${process.env.DDEV_PRIMARY_URL_WITHOUT_PORT}:5173`
      : undefined,
  },
  plugins: [
    tailwindcss(),
    kirby({
      kirbyConfigDir: 'site/config',
      watch: [
        'site/(templates|snippets|controllers|models)/**/*.php',
        'data/storage/content/**/*',
        'data/storage/languages/**/*',
      ],
    }),
  ],
}))
