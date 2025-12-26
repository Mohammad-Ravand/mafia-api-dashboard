<!DOCTYPE html>
<!--
Item Name: SeenBoard - Web App & Admin Dashboard Template
Version: 1.0
Author: Mt.rezaei
-->
<html lang="fa">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>SeenBoard - Dashboard</title>
    <meta name="description" content="SeenBoard is a Web App and Admin Dashboard Template built with Bootstrap 4">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    @include('admin.partials.head')

    @vite(['resources/css/app.css', 'resources/css/admin/admin.css', 'resources/js/app.js'])
</head>

<body id="page-top">
    <!-- Begin Preloader -->
    <x-ui.preloader />
    <!-- End Preloader -->

    <div class="page">
        <!-- Begin Header -->
        <header class="header">
            <x-admin.head-navigation />
        </header>
        <!-- End Header -->

        <!-- Begin Page Content -->
        <div class="page-content d-flex flex-column align-items-stretch">
            <div class="default-sidebar">
                <x-admin.main-navigation />
            </div>
            <!-- End Left Sidebar -->
            <div class="content-inner">
                @yield('content')

               <div class="container-fluid">
                    <x-admin.footer />
                    <a href="#" class="go-top"><i class="la la-arrow-up"></i></a>
               </div>

            </div>
            <!-- End Content -->
        </div>
        <!-- End Page Content -->
    </div>
    @include('admin.partials.script')
</body>

</html>
