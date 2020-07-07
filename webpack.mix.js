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

// mix.js('resources/js/app.js', 'public/js')
//     .sass('resources/sass/app.scss', 'public/css');

mix.js(['resources/js/sleek.js',
	'resources/js/custom.js',
	'resources/js/chart.js',
	'resources/js/date-range.js',
	'resources/js/map.js'],'public/js/my-app.js');

// mix.js(['resources/plugins/jquery/jquery.min.js',
// 	'resources/plugins/bootstrap/js/bootstrap.bundle.min.js',
// 	'resources/plugins/toaster/toastr.min.js',
// 	'resources/plugins/slimscrollbar/jquery.slimscroll.min.js',
// 	'resources/plugins/charts/Chart.min.js',
// 	'resources/plugins/ladda/spin.min.js',
// 	'resources/plugins/ladda/ladda.min.js',
// 	'resources/plugins/jquery-mask-input/jquery.mask.min.js',
// 	'resources/plugins/select2/js/select2.min.js',
// 	'resources/plugins/jvectormap/jquery-jvectormap-2.0.3.min.js',
// 	'resources/plugins/jvectormap/jquery-jvectormap-world-mill.js',
// 	'resources/plugins/daterangepicker/moment.min.js',
// 	'resources/plugins/daterangepicker/daterangepicker.js',
// 	'resources/plugins/jekyll-search.min.js'],'public/js/my-js.js');

mix.styles(['resources/plugins/select2/css/select2.min.css',
	'resources/plugins/ladda/ladda.min.css',
	'resources/plugins/jvectormap/jquery-jvectormap-2.0.3.css',
	'resources/plugins/flag-icons/css/flag-icon.min.css',
	'resources/plugins/nprogress/nprogress.css',
	'resources/plugins/toaster/toaster.min.css',
	'resources/plugins/daterangepicker/daterangepicker.css',
	'resources/css/sleek.css'],'public/css/my-style.css');
