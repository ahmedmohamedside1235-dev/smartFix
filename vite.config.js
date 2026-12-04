import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { google } from 'laravel-vite-plugin/fonts';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.scss',
                'resources/js/app.js',
                'resources/css/Auth/auth.scss',
                'resources/css/Admin/admin.scss',
                'resources/js/admins/admin.js'
            ],
            refresh: true,
            // fonts: [
            // ],
            assets: ['resources/images/**']
        }),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
