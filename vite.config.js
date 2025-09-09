import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),

        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/masks.js' // Adicione esta linha
            ],
            refresh: true,
        }),
    ],
     

    resolve: {
        alias: {
            '@': '/resources/js',
        },
    },
    optimizeDeps: {
        include: ['bootstrap-icons/font'],
    }

});
