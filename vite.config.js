import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import { ViteImageOptimizer } from 'vite-plugin-image-optimizer';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/js/admin-dashboard.js', 'resources/js/home.js', 'resources/js/user-engagement.js'],
            refresh: true,
        }),
        tailwindcss(),
        ViteImageOptimizer({
            /* pass your config */
            test: /\.(jpe?g|png|gif|tiff|webp|avif)$/i,
            exclude: undefined,
            include: undefined,
            includePublic: true,
            logStats: true,
            ansiColors: true,
            svg: {
                multipass: true,
                plugins: [
                    {
                        name: 'preset-default',
                        params: {
                            overrides: {
                                cleanupNumericValues: false,
                                removeViewBox: false, // https://github.com/svg/svgo/issues/1128
                            },
                            cleanupIDs: {
                                minify: false,
                                remove: false,
                            },
                            convertPathData: false,
                        },
                    },
                    'sortAttrs',
                    {
                        name: 'removeAttrs',
                        params: {
                            attrs: '(data-name|data-.*|id)',
                        },
                    },
                ],
            },
            png: {
                // https://sharp.pixelplumbing.com/api-output#png
                quality: 80,
            },
            jpeg: {
                // https://sharp.pixelplumbing.com/api-output#jpeg
                quality: 80,
            },
            jpg: {
                // https://sharp.pixelplumbing.com/api-output#jpeg
                quality: 80,
            },
            webp: {
                // https://sharp.pixelplumbing.com/api-output#webp
                quality: 80,
            },
            avif: {
                // https://sharp.pixelplumbing.com/api-output#avif
                quality: 80,
            },
        }),
    ],
    build: {
        rollupOptions: {
            output: {
                manualChunks: {
                    // Split vendor chunks for better caching
                    vendor: ['alpinejs'],
                    charts: ['chart.js', 'chartjs-plugin-annotation', 'chartjs-plugin-datalabels'],
                    date: ['date-fns'],
                },
            },
        },
        // Enable CSS code splitting
        cssCodeSplit: true,
        // Minify JS and CSS
        minify: 'esbuild',
        // Generate CSS sourcemaps in development
        sourcemap: true,
    },
    // Enable gzip compression
    server: {
        headers: {
            'Cache-Control': 'no-cache',
        },
    },
});
