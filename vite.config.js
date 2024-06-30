import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "public/assets/styles/index.scss",
                "public/assets/scripts/index.js",
            ],
            refresh: true,
        }),
    ],
});
