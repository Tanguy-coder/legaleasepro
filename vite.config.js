import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['public/assets/styles/index.scss', 'public/assets/script/index.js'],
            refresh: true,
        }),
    ],
});
