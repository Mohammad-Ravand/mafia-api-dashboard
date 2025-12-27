<!-- Begin Side Navbar -->
<nav class="side-navbar box-scroll sidebar-scroll">
    <!-- Begin Main Navigation -->
    <ul class="list-unstyled">
        <a href="‌{{ route("dashboard") }}"><i class="la la-columns"></i><span>داشبورد</span></a>
        <a href="{{ route('scenarios.index') }}"><i class="la la-book"></i><span>سناریو ها</span></a>
        <a href="{{ route('roles.index') }}"><i class="la la-user-secret"></i><span>نقش ها</span></a>
        <a href="{{ route('games.index') }}"><i class="la la-gamepad"></i><span>بازی ها</span></a>

        @if(auth()->check() && auth()->user()->isSuperAdmin())
            <a href="{{ route('admins.index') }}"><i class="la la-users"></i><span>مدیریت ادمین‌ها</span></a>
        @endif
    </ul>
    <!-- End Main Navigation -->
</nav>
<!-- End Side Navbar -->
