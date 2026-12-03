import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

let viteConfig = {};
let laravelInput = [];

try {
    viteConfig = require('./app/MainCms/vite.config').default;
    laravelInput = viteConfig.plugins.laravel.input ?? [];
} catch (error) {
    console.warn("Failed to load vite.config file. Using default Vite configuration.");
}


const defaultConfig = {
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                ...laravelInput,
            ],
            refresh: true,
        }),
    ],
};

export default defineConfig({
    ...viteConfig,
    ...defaultConfig,
});
