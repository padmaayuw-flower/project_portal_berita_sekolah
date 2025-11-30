const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel applications. By default, we are compiling the CSS
 | file for the application as well as bundling up all the JS files.
 |
 */

mix.js('resources/js/app.js', 'public/js')
    .js('resources/js/home.js', 'public/js')
    .js('resources/js/analytics.js', 'public/js')
    .js('resources/js/advanced-search.js', 'public/js')
    .js('resources/js/enhanced-pagination.js', 'public/js')
    .postCss('resources/css/app.css', 'public/css', [
        require('tailwindcss'),
        require('autoprefixer'),
    ])
    .options({
        processCssUrls: false,
        terser: {
            terserOptions: {
                compress: {
                    drop_console: true,
                    drop_debugger: true,
                    pure_funcs: ['console.log', 'console.info', 'console.debug', 'console.warn'],
                },
                mangle: {
                    safari10: true,
                },
                output: {
                    comments: false,
                },
            },
            extractComments: false,
        },
    })
    .sourceMaps(!mix.inProduction())
    .version();

// Production optimizations
if (mix.inProduction()) {
    mix.options({
        cssNano: {
            preset: ['default', {
                discardComments: { removeAll: true },
                normalizeWhitespace: true,
                minifySelectors: true,
                minifyGradients: true,
                minifyParams: true,
                convertToAbsoluteUrls: true,
                colormin: true,
                optimizeFontValues: true,
                optimizeBackground: true,
                optimizeBorderRadius: true,
                optimizeFilter: true,
                minifyFontWeight: true,
                minifySelectors: true,
                normalizeUrl: true,
                svgo: true,
            }]
        }
    })
    .disableNotifications()
    .options({
        // Optimize for production
        processCssUrls: true,
        purifyCss: {
            paths: [
                'resources/views/**/*.blade.php',
                'resources/js/**/*.js',
            ],
            extensions: ['.html', '.js', '.php', '.vue'],
            purifyOptions: {
                whitelist: [
                    '*transition*',
                    '*animation*',
                    '*hover*',
                    '*focus*',
                    '*active*',
                    '*disabled*',
                    '*group-hover*',
                    '*group-focus*',
                ],
            },
        },
    });
}

// Development settings
if (!mix.inProduction()) {
    mix.browserSync({
        proxy: 'localhost:8000',
        open: false,
        notify: false,
        files: [
            'resources/views/**/*.blade.php',
            'resources/js/**/*.js',
            'resources/css/**/*.css',
            'app/**/*.php',
        ],
    });
}

// Critical CSS extraction
mix.then(() => {
    if (mix.inProduction()) {
        const fs = require('fs');
        const path = require('path');
        
        // Extract critical CSS for homepage
        const cssPath = path.join(__dirname, 'public/css/app.css');
        if (fs.existsSync(cssPath)) {
            const css = fs.readFileSync(cssPath, 'utf8');
            
            // Extract critical CSS (simplified version)
            const criticalCss = css
                .split('\n')
                .filter(line => {
                    // Keep essential styles
                    return line.includes('bg-') || 
                           line.includes('text-') || 
                           line.includes('font-') || 
                           line.includes('display') || 
                           line.includes('position') ||
                           line.includes('z-index') ||
                           line.includes('overflow');
                })
                .join('\n');
            
            fs.writeFileSync(path.join(__dirname, 'public/css/critical.css'), criticalCss);
        }
    }
});
