<nav class="navbar fixed-top">
    <!-- Begin Search Box-->
    <div class="search-box">
        <button class="dismiss"><i class="ion-close-round"></i></button>
        <form id="searchForm" action="#" role="search">
            <input type="search" placeholder="جستجو کنید ..." class="form-control">
        </form>
    </div>
    <!-- End Search Box-->
    <!-- Begin Topbar -->
    <div class="navbar-holder d-flex align-items-center align-middle justify-content-between">
        <!-- Begin Logo -->
        <div class="navbar-header">
            <a href="db-default.html" class="navbar-brand">
                <div class="brand-image brand-big">
                    <img src="/assets/img/logo-big.png" alt="logo" class="logo-big">
                </div>
                <div class="brand-image brand-small">
                    <img src="/assets/img/logo.png" alt="logo" class="logo-small">
                </div>
            </a>
            <!-- Toggle Button -->
            <a id="toggle-btn" href="#" class="menu-btn active">
                <span></span>
                <span></span>
                <span></span>
            </a>
            <!-- End Toggle -->
        </div>
        <!-- End Logo -->
        <!-- Begin Navbar Menu -->
        <ul class="nav-menu list-unstyled d-flex flex-md-row align-items-md-center pull-right">

            <!-- User -->
            <li class="nav-item d-flex align-items-center">
                <span class="navbar-text ml-3">{{ $currentDate }}</span>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="ml-3 mb-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-secondary">خروج</button>
                </form>
            </li>
            <!-- End User -->

        </ul>
        <!-- End Navbar Menu -->
    </div>
    <!-- End Topbar -->
</nav>
