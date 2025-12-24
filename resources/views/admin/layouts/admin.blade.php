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

        @include('admin.partials.admin.head')
    </head>
    <body id="page-top">
        @yield('content')
        @include('admin.partials.admin.script')
    </body>
</html>
