import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/filament/admin/theme.css',
            ],
            refresh: true,
        }),
        tailwindcss(), // untuk app.css (v4)
    ],
    css: {
        // Filament theme.css pakai postcss + tailwind v3
        postcss: './postcss.config.js',
    },
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});