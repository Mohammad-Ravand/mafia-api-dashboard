@extends('admin.layouts.admin')

@section('content')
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
                            <li class="breadcrumb-item active">ویرایش ادمین</li>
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

        <div class="row flex-row">
            <div class="col-xl-12">
                <!-- Form -->
                <div class="widget has-shadow">
                    <div class="widget-header bordered no-actions d-flex align-items-center">
                        <h4>ویرایش ادمین</h4>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                    <div class="widget-body">
                        <form class="needs-validation" method="POST"
                            action="{{ route('admins.update', $admin->id) }}" enctype="multipart/form-data" novalidate>
                            @csrf
                            @method('PUT')

                            <div class="form-group row d-flex align-items-start mb-5">
                                <label class="col-lg-3 form-control-label d-flex">نام <span class="text-danger">*</span></label>
                                <div class="col-lg-5">
                                    <input type="text" name="firstname" value="{{ old('firstname', $admin->firstname) }}"
                                        class="form-control" placeholder="نام ادمین را وارد کنید" required>
                                    @error('firstname')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row d-flex align-items-start mb-5">
                                <label class="col-lg-3 form-control-label d-flex">نام خانوادگی</label>
                                <div class="col-lg-5">
                                    <input type="text" name="lastname" value="{{ old('lastname', $admin->lastname) }}"
                                        class="form-control" placeholder="نام خانوادگی ادمین را وارد کنید">
                                    @error('lastname')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row d-flex align-items-start mb-5">
                                <label class="col-lg-3 form-control-label d-flex">موبایل/ایمیل <span class="text-danger">*</span></label>
                                <div class="col-lg-5">
                                    <input type="text" name="mobile" value="{{ old('mobile', $admin->mobile) }}"
                                        class="form-control" placeholder="موبایل یا ایمیل ادمین را وارد کنید" required>
                                    @error('mobile')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row d-flex align-items-start mb-5">
                                <label class="col-lg-3 form-control-label d-flex">رمز عبور جدید</label>
                                <div class="col-lg-5">
                                    <input type="password" name="password" class="form-control" placeholder="در صورت تمایل به تغییر رمز عبور، وارد کنید">
                                    <small class="form-text text-muted">در صورتی که نمی‌خواهید رمز عبور تغییر کند، این فیلد را خالی بگذارید.</small>
                                    @error('password')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row d-flex align-items-start mb-5">
                                <label class="col-lg-3 form-control-label d-flex">تکرار رمز عبور</label>
                                <div class="col-lg-5">
                                    <input type="password" name="password_confirmation" class="form-control" placeholder="تکرار رمز عبور جدید">
                                </div>
                            </div>

                            <div class="form-group row d-flex align-items-start mb-5">
                                <label class="col-lg-3 form-control-label d-flex">تصویر پروفایل</label>
                                <div class="col-lg-5">
                                    @if($admin->image)
                                        <div class="mb-3">
                                            <img src="{{ asset('storage/' . $admin->image) }}" alt="Current Image" style="max-width: 200px; max-height: 200px; border-radius: 8px;">
                                        </div>
                                    @endif
                                    <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/jpg,image/gif">
                                    <small class="form-text text-muted">فرمت‌های مجاز: JPG, JPEG, PNG, GIF - حداکثر حجم: 2MB</small>
                                    @error('image')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row d-flex align-items-start mb-5">
                                <label class="col-lg-3 form-control-label d-flex">وضعیت</label>
                                <div class="col-lg-5">
                                    <div class="mb-3">
                                        <div class="styled-radio">
                                            <input type="radio" value="1" {{ old('active', $admin->active) == 1 ? 'checked' : '' }}
                                                name="active" id="admin_radio_active">
                                            <label for="admin_radio_active">فعال</label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="styled-radio">
                                            <input type="radio" value="0" {{ old('active', $admin->active) == 0 ? 'checked' : '' }}
                                                name="active" id="admin_radio_inactive">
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
    </div>
@endsection
