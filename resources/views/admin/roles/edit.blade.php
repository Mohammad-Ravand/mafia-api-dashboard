@extends('admin.layouts.admin')

@section('content')

    <div class="page">
        <div class="container-fluid">
        <!-- Begin Page Header-->
        <div class="row">
            <div class="page-header">
                <div class="d-flex align-items-center">
                    <h2 class="page-header-title">نقش‌ها</h2>
                    <div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="ti ti-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{ route('roles.index') }}">نقش‌ها</a></li>
                            <li class="breadcrumb-item active">ویرایش نقش</li>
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
                        <h4>ویرایش نقش</h4>
                    </div>
                    <div class="widget-body">
                        <form class="needs-validation" method="POST" action="{{ route('roles.update', $role->id) }}" novalidate>
                            @csrf
                            @method('PUT')
                            <div class="form-group row mb-5">
                                <label class="col-lg-3 form-control-label">نام نقش <span class="text-danger">*</span></label>
                                <div class="col-lg-5">
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="نام نقش را وارد کنید" value="{{ old('name', $role->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row mb-5">
                                <label class="col-lg-3 form-control-label">نوع نقش <span class="text-danger">*</span></label>
                                <div class="col-lg-5">
                                    <select name="type" class="form-control @error('type') is-invalid @enderror" required>
                                        <option value="">نوع نقش را انتخاب کنید</option>
                                        @foreach ($roleTypes as $value => $label)
                                            <option value="{{ $value }}" {{ old('type', $role->type?->value) == $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row mb-5">
                                <label class="col-lg-3 form-control-label">وضعیت</label>
                                <div class="col-lg-5">
                                    <div class="mb-3">
                                        <div class="styled-radio">
                                            <input type="radio" value="1" {{ old('active', $role->active) ? 'checked' : '' }}
                                                name="active" id="role_radio_active">
                                            <label for="role_radio_active">فعال</label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="styled-radio">
                                            <input type="radio" value="0" {{ !old('active', $role->active) ? 'checked' : '' }}
                                                name="active" id="role_radio_inactive">
                                            <label for="role_radio_inactive">غیر فعال</label>
                                        </div>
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
