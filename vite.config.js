// vite.config.js
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
  plugins: [
    laravel({
      input: [
        'resources/css/Admin/layout/app.css',
        'resources/css/Admin/layout/header.css',
        'resources/css/Admin/layout/sidebar.css',
        'resources/css/Admin/layout/footer.css',
        'resources/js/Admin/layout/app.js',
      ],
      refresh: true,
    }),
  ],
  resolve: {
    alias: {
      '$': 'jquery',
      'jquery': 'jquery'
    }
  }
});