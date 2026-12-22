import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';
import { viteStaticCopy } from 'vite-plugin-static-copy';
export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/additions/helpers.js',
                'resources/js/additions/api.js',
                'resources/js/additions/load-content.js',
                'resources/js/pages/login.js',
                'resources/js/pages/register.js',
                'resources/js/pages/profile.js',
                'resources/js/pages/plan.js',
                'resources/js/pages/panel.js',
                'resources/js/pages/schedule.js'
            ],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
        viteStaticCopy({
            targets: [
                {
                    src: 'resources/assets/**',
                    dest: '.'
                },
            ]
        })
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
