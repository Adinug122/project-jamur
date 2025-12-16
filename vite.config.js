import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    server: {
        host: true,        // ⬅️ WAJIB
        port: 5174,        // samakan dengan yang kamu share
        strictPort: true,
        hmr: {
            host: 'localhost', // ⬅️ WAJIB untuk Live Share
        },
    },
});