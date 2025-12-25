import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            // how add admin folder in resouces


            input: [
                'resources/admin/admin.css','resources/admin/admin.js',
                'resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
