@extends('admin.layouts.admin')

@section('content')
    <div class="page">
        <div class="container-fluid">
            <!-- Begin Page Header-->
            <div class="row">
                <div class="page-header">
                    <div class="d-flex align-items-center">
                        <h2 class="page-header-title">مدیریت ادمین‌ها</h2>
                        <div>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="ti ti-home"></i></a></li>
                                <li class="breadcrumb-item"><a href="{{ route('admins.index') }}">ادمین‌ها</a></li>
                                <li class="breadcrumb-item active">ایجاد ادمین جدید</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Page Header -->

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="row">
                <div class="col-xl-12">
                    <!-- Form -->
                    <div class="widget has-shadow">
                        <div class="widget-header bordered no-actions d-flex align-items-center">
                            <h4>ایجاد ادمین جدید</h4>
                        </div>
                        <div class="widget-body">
                            <form class="needs-validation" method="POST" action="{{ route('admins.store') }}" enctype="multipart/form-data" novalidate>
                                @csrf

                                <div class="form-group row mb-5">
                                    <label class="col-lg-3 form-control-label">نام <span class="text-danger">*</span></label>
                                    <div class="col-lg-5">
                                        <input type="text" name="firstname" value="{{ old('firstname') }}" class="form-control" placeholder="نام ادمین را وارد کنید" required>
                                        @error('firstname')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group row mb-5">
                                    <label class="col-lg-3 form-control-label">نام خانوادگی</label>
                                    <div class="col-lg-5">
                                        <input type="text" name="lastname" value="{{ old('lastname') }}" class="form-control" placeholder="نام خانوادگی ادمین را وارد کنید">
                                        @error('lastname')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group row mb-5">
                                    <label class="col-lg-3 form-control-label">موبایل/ایمیل <span class="text-danger">*</span></label>
                                    <div class="col-lg-5">
                                        <input type="text" name="mobile" value="{{ old('mobile') }}" class="form-control" placeholder="موبایل یا ایمیل ادمین را وارد کنید" required>
                                        @error('mobile')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group row mb-5">
                                    <label class="col-lg-3 form-control-label">رمز عبور <span class="text-danger">*</span></label>
                                    <div class="col-lg-5">
                                        <input type="password" name="password" class="form-control" placeholder="رمز عبور را وارد کنید" required>
                                        @error('password')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group row mb-5">
                                    <label class="col-lg-3 form-control-label">تکرار رمز عبور <span class="text-danger">*</span></label>
                                    <div class="col-lg-5">
                                        <input type="password" name="password_confirmation" class="form-control" placeholder="تکرار رمز عبور را وارد کنید" required>
                                    </div>
                                </div>

                                <div class="form-group row mb-5">
                                    <label class="col-lg-3 form-control-label">تصویر پروفایل</label>
                                    <div class="col-lg-5">
                                        <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/jpg,image/gif">
                                        <small class="form-text text-muted">فرمت‌های مجاز: JPG, JPEG, PNG, GIF - حداکثر حجم: 2MB</small>
                                        @error('image')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group row mb-5">
                                    <label class="col-lg-3 form-control-label">وضعیت</label>
                                    <div class="col-lg-5">
                                        <div class="mb-3">
                                            <div class="styled-radio">
                                                <input type="radio" value="1" checked name="active" id="admin_radio_active">
                                                <label for="admin_radio_active">فعال</label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <div class="styled-radio">
                                                <input type="radio" value="0" name="active" id="admin_radio_inactive">
                                                <label for="admin_radio_inactive">غیر فعال</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-center pb-5">
                                    <button class="btn btn-gradient-01" type="submit">ارسال فرم</button>
                                    <a href="{{ route('admins.index') }}" class="btn btn-shadow">انصراف</a>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- End Form -->
                </div>
            </div>
            <!-- End Row -->
        </div>
    </div>
@endsection
