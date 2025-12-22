@extends('layouts.auth')

@section('content')
    <!-- Begin Preloader -->
    <div id="preloader">
        <div class="canvas">
            <img src="/assets/img/logo.png" alt="logo" class="loader-logo">
            <div class="spinner"></div>
        </div>
    </div>
    <!-- End Preloader -->
    <!-- Begin Container -->
    <div class="container-fluid no-padding h-100">
        <div class="row flex-row h-100 bg-white">
            <!-- Begin Left Content -->
            <div class="col-xl-3 col-lg-5 col-md-5 col-sm-12 col-12 no-padding">
                <div class="seenbord-bg background-03">
                    <div class="seenboard-overlay overlay-08"></div>
                    <div class="authentication-col-content-2 mx-auto text-center">
                        <div class="logo-centered">
                            <a href="db-default.html">
                                <img src="/assets/img/logo.png" alt="logo">
                            </a>
                        </div>
                        <h1>عضویت در شبکه</h1>
                        <span class="description">
                            پنل مدیریتی سین بورد کامل و زیبا برای پیاده سازی ایده هایتان می توانید بهترین گزینه ها را ببنید
                            و انتخاب کنید.
                        </span>
                    </div>
                </div>
            </div>
            <!-- End Left Content -->
            <!-- Begin Right Content -->
            <div class="col-xl-9 col-lg-7 col-md-7 col-sm-12 col-12 my-auto no-padding">
                <!-- Begin Form -->
                <div class="authentication-form-2 mx-auto">
                    <div class="tab-content" id="animate-tab-content">
                        <!-- Begin Sign In -->
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div role="tabpanel" class="tab-pane show active" id="singin" aria-labelledby="singin-tab">
                                <h3>به سـین بورد خوش آمدید</h3>

                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <div class="group material-input">
                                    <input type="text" name="mobile" required value="{{ old('mobile') }}">
                                    <span class="highlight"></span>
                                    <span class="bar"></span>
                                    <label>موبایل</label>
                                </div>
                                <div class="group material-input">
                                    <input type="password" name="password" required>
                                    <span class="highlight"></span>
                                    <span class="bar"></span>
                                    <label>پسورد</label>
                                </div>
                                <div class="row">
                                    <div class="col text-left">
                                        <div class="styled-checkbox">
                                            <input type="checkbox" name="remember" id="remeber">
                                            <label for="remeber">مرا به خاطر بسپار</label>
                                        </div>
                                    </div>
                                    <div class="col text-right">
                                        <a href="pages-forgot-password.html">فراموشی رمز عبور</a>
                                    </div>
                                </div>
                                <div class="sign-btn text-center">
                                    <button type="submit" class="btn btn-lg btn-gradient-01">
                                        ورود
                                    </button>
                                </div>
                            </div>
                        </form>
                        <!-- End Sign In -->
                    </div>
                </div>
                <!-- End Form -->
            </div>
            <!-- End Right Content -->
        </div>
        <!-- End Row -->
    </div>
    <!-- End Container -->
@endsection
