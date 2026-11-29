import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig( {
    server: {
        host: '127.0.0.1',
        port: 5173,
        strictPort: false,
        hmr: {
            host: '127.0.0.1',
        },
    },
    plugins: [
        laravel( {
            input: [
                'resources/css/app.css',
                'resources/js/app.js',

                // Admin dashboard (Tabler)
                'resources/css/admin.css',
                'resources/js/admin.js',
            ],
            refresh: true,
        } ),
    ],
} );
