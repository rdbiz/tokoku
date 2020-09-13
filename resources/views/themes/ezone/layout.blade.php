<!doctype html>
<html class="no-js" lang="zxx">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>Ezone - eCommerce HTML5 Template</title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <!-- Favicon -->
        <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">
		
		<!-- all css here -->
        <link rel="stylesheet" href="{{asset('theme/ezone/assets/css/bootstrap.min.css')}}">
        <link rel="stylesheet" href="{{asset('theme/ezone/assets/css/magnific-popup.css')}}">
        <link rel="stylesheet" href="{{asset('theme/ezone/assets/css/animate.css')}}">
        <link rel="stylesheet" href="{{asset('theme/ezone/assets/css/owl.carousel.min.css')}}">
        <link rel="stylesheet" href="{{asset('theme/ezone/assets/css/themify-icons.css')}}">
        <link rel="stylesheet" href="{{asset('theme/ezone/assets/css/pe-icon-7-stroke.css')}}">
        <link rel="stylesheet" href="{{asset('theme/ezone/assets/css/icofont.css')}}">
        <link rel="stylesheet" href="{{asset('theme/ezone/assets/css/meanmenu.min.css')}}">
        <link rel="stylesheet" href="{{asset('theme/ezone/assets/css/jquery-ui.css')}}">
        <link rel="stylesheet" href="{{asset('theme/ezone/assets/css/bundle.css')}}">
        <link rel="stylesheet" href="{{asset('theme/ezone/assets/css/style.css')}}">
        <link rel="stylesheet" href="{{asset('theme/ezone/assets/css/responsive.css')}}">
        <script src="{{asset('theme/ezone/assets/js/vendor/modernizr-2.8.3.min.js')}}"></script>
        <meta name="csrf-token" content="{{ csrf_token() }}">
    </head>
    <body>
        <!--[if lt IE 8]>
        <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
        <![endif]-->
        <!-- header start -->
        @include('themes.ezone.component.header')
        <!-- header end -->
        @yield('content')

        
		@include('themes.ezone.component.footer')
        <!-- modal -->
        @include('themes.ezone.component.modal')
		
		
		
		
		
		<!-- all js here -->
        <script src="{{asset('/theme/ezone/assets/js/vendor/jquery-1.12.0.min.js')}}"></script>
        <script src="{{asset('/theme/ezone/assets/js/popper.js')}}"></script>
        <script src="{{asset('/theme/ezone/assets/js/bootstrap.min.js')}}"></script>
        <script src="{{asset('/theme/ezone/assets/js/jquery.magnific-popup.min.js')}}"></script>
        <script src="{{asset('/theme/ezone/assets/js/isotope.pkgd.min.js')}}"></script>
        <script src="{{asset('/theme/ezone/assets/js/imagesloaded.pkgd.min.js')}}"></script>
        <script src="{{asset('/theme/ezone/assets/js/jquery.counterup.min.js')}}"></script>
        <script src="{{asset('/theme/ezone/assets/js/waypoints.min.js')}}"></script>
        <script src="{{asset('/theme/ezone/assets/js/ajax-mail.js')}}"></script>
        <script src="{{asset('/theme/ezone/assets/js/owl.carousel.min.js')}}"></script>
        <script src="{{asset('/theme/ezone/assets/js/plugins.js')}}"></script>
        <script src="{{asset('/theme/ezone/assets/js/main.js')}}"></script>
        <script src="{{asset('/theme/ezone/assets/js/app.js')}}"></script>
        <script type="text/javascript">
            $(".delete").on("click",function(){
                return confirm("Do you want to remove this ?");
            });
        </script>
    </body>
</html>
