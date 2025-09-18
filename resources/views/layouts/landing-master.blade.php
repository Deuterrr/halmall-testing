<!DOCTYPE html>
<html lang="en" dir="ltr" data-nav-layout="horizontal" data-nav-style="menu-click" data-menu-position="fixed" class="light" data-toggled="close">

    <head>

        <!-- Meta Data -->
        <meta charset="UTF-8">
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="Description" content="Laravel Tailwind Responsive Admin Web Dashboard Template">
        <meta name="Author" content="Spruko Technologies Private Limited">
        <meta name="keywords" content="admin dashboard laravel, dashboard for laravel, laravel components, laravel dashboards, laravel firebase, laravel tailwind admin template, laravel tailwind template, laravel template, laravel template admin, laravel ui, tailwind framework, tailwind ui dashboard, tailwind css laravel, tailwind css ui, tailwind ui dashboard.">
    
        <!-- Title-->
        <title> Zynix - Laravel Tailwind Premium Admin & Dashboard Template </title>
        
        <!-- Favicon -->
        <link rel="icon" href="{{asset('build/assets/images/brand-logos/favicon.ico')}}" type="image/x-icon">

        <!-- Icons CSS -->
        <link href="{{asset('build/assets/icon-fonts/icons.css')}}" rel="stylesheet">

        @include('layouts.components.landingpage.styles')
        
        <!-- APP CSS & APP SCSS -->
        @vite(['resources/sass/app.scss' ])

        @yield('styles')

    </head>

    <body class="landing-body">

        <!-- Start::main-switcher -->
        @include('layouts.components.landingpage.switcher')
        <!-- End::main-switcher -->

        <div class="landing-page-wrapper">

            <!-- Start::main-header -->
            @include('layouts.components.landingpage.main-header')
            <!-- End::main-header -->

            <!-- Start::main-sidebar -->
            @include('layouts.components.landingpage.main-sidebar')
            <!-- End::main-sidebar -->

            <!-- Start::app-content -->
            <div class="main-content landing-main px-0">

                @yield('content')

            </div>
            <!-- End::main-content -->
                
        </div>
        <!--app-content closed-->

        @yield('modals')  

        <!-- Scripts -->
        @include('layouts.components.landingpage.scripts')        
      
    </body> 

</html>
