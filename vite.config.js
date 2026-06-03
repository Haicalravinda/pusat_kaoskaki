import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/pages/home.css',
                'resources/js/pages/home.js',
                'resources/css/pages/about.css',
                'resources/js/pages/about.js',
                'resources/css/pages/products.css',
                'resources/js/pages/products.js',
                'resources/css/pages/gallery.css',
                'resources/js/pages/gallery.js',
                'resources/css/pages/reseller.css',
                'resources/js/pages/reseller.js',
                'resources/css/pages/contact.css',
                'resources/js/pages/contact.js',
            ],
            refresh: true,
        }),
    ],
});
