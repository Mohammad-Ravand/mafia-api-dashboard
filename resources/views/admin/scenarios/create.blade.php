@extends('admin.layouts.admin')

@section('content')

    <div class="page">
        <div class="container-fluid">
        <!-- Begin Page Header-->
        <div class="row">
            <div class="page-header">
                <div class="d-flex align-items-center">
                    <h2 class="page-header-title">سناریو ها</h2>
                    <div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="db-default.html"><i class="ti ti-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="#">اجزاء</a></li>
                            <li class="breadcrumb-item active">سناریو ها</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Page Header -->
        <div class="row">
            <div class="col-xl-12">
                <!-- Form -->
                <div class="widget has-shadow">
                    <div class="widget-header bordered no-actions d-flex align-items-center">
                        <h4>ایجاد سناریو جدید</h4>
                    </div>
                    <div class="widget-body">
                        <form class="needs-validation" method="POST" action="{{ route('scenarios.store') }}" novalidate>
                            @csrf
                                <div class="form-group row mb-5">
                                <label class="col-lg-3 form-control-label">نام سناریو</label>
                                <div class="col-lg-5">
                                    <input type="text" name="name" class="form-control" placeholder="نام خود سناریو را وارد کنید">
                                    @error('name')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row d-flex align-items-start mb-5">
                                <label class="col-lg-3 form-control-label d-flex">وضعیت</label>
                                <div class="col-lg-5">
                                    <div class="mb-3">
                                        <div class="styled-radio">
                                            <input type="radio" value="1" checked name="active" id="senario_radio_active">
                                            <label for="senario_radio_active"> فعال</label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="styled-radio">
                                            <input type="radio" value="0" name="active" id="senario_radio_inactive">
                                            <label for="senario_radio_inactive"> غیر فعال</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row mb-5">
                                <label class="col-lg-3 form-control-label">انتخاب نقش</label>
                                <div class="col-lg-9 offset-lg-3 d-flex flex-wrap ">
                                    @foreach ($roles as $role)
                                        <div class="styled-checkbox mr-3">
                                            <input type="checkbox" name="role_ids[]" value="{{ $role->id }}" id="{{ $role->id }}">
                                            <label for="{{ $role->id }}">{{$role->name}}</label>
                                        </div>
                                        @endforeach
                                        @error('role_ids')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                </div>
                            </div>

                            </div>
                            <div class="text-center pb-5">
                                <button class="btn btn-gradient-01" type="submit">ارسال فرم</button>
                                <button class="btn btn-shadow" type="reset">بازگردانی</button>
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
