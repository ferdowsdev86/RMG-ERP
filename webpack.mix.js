const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */

mix
    .webpackConfig({
        resolve: {
            alias: {
                '@': path.resolve(__dirname, 'resources/js')
            }
        }
    })
    .js('resources/js/app.js', 'public/js')
    .js('resources/js/hr_app.js', 'public/js')
    .js('resources/js/os_app.js', 'public/js')
    .js('resources/js/report_app.js', 'public/js')
    .js('resources/js/merchandising_app.js', 'public/js')
    .js('resources/js/commercial_app.js', 'public/js')
    .js('resources/js/store_app.js', 'public/js')
    .js('resources/js/production_app.js', 'public/js')
    .js('resources/js/others_app.js', 'public/js')
    .js('resources/js/socket.js', 'public/js')
    .js('resources/js/transport_app.js', 'public/js')
    .js('resources/js/finance_app.js', 'public/js')
    .js('resources/js/purchase_app.js', 'public/js')
    .js('resources/js/wash.js', 'public/js')
    .js('resources/js/audit.js', 'public/js')
    .sass('resources/sass/app.scss', 'public/css');

mix.styles([
    'public/assets/css/typography.css',
    'public/assets/css/style.css',
    'public/assets/css/bootstrap-float-label.min.css',
    // 'node_modules/vuetify/dist/vuetify.min.css',
    'public/assets/css/toastr.min.css',
    'public/plugins/DataTables/datatables.css',
    // 'public/assets/css/select2.min.css',
    //'public/assets/css/responsive.css',
], 'public/assets/css/all.css');

mix.scripts([
    // 'public/assets/js/jquery.min.js',
    'public/assets/js/select2.min.js',
    'public/assets/js/smooth-scrollbar.js',
    'public/assets/js/notify/notify.js',
    'public/assets/js/toastr.min.js',
    'public/plugins/DataTables/datatables.min.js',
], 'public/assets/js/all.js');

if (mix.inProduction()) {
    mix.version();
}
