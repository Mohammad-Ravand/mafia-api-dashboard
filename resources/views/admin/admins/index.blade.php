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
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i
                                        class="ti ti-home"></i></a></li>
                            <li class="breadcrumb-item active">ادمین‌ها</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Page Header -->

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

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
                <!-- Hover -->
                <div class="widget has-shadow">
                    <div class="widget-header bordered no-actions d-flex align-items-center">
                        <h4>لیست ادمین‌ها</h4>
                        <div class="ml-auto">
                            <a href="{{ route('admins.create') }}" class="btn btn-gradient-01">ایجاد ادمین جدید</a>
                        </div>
                    </div>
                    <div class="widget-body">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>ایدی</th>
                                        <th>تصویر</th>
                                        <th>نام</th>
                                        <th>نام خانوادگی</th>
                                        <th>موبایل/ایمیل</th>
                                        <th><span style="width:100px;">وضعیت</span></th>
                                        <th>تنظیمات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($admins as $admin)
                                        <tr>
                                            <td><span class="text-primary">{{ $admin->id }}</span></td>
                                            <td>
                                                @if($admin->image)
                                                    <img src="{{ asset('storage/' . $admin->image) }}"
                                                         alt="{{ $admin->firstname }}"
                                                         style="width: 45px; height: 45px; border-radius: 50%; object-fit: cover; border: 2px solid #e0e0e0;">
                                                @else
                                                    <div style="width: 45px; height: 45px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: inline-flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 18px;">
                                                        {{ substr($admin->firstname, 0, 1) }}
                                                    </div>
                                                @endif
                                            </td>
                                            <td>{{ $admin->firstname }}</td>
                                            <td>{{ $admin->lastname ?? '-' }}</td>
                                            <td>{{ $admin->mobile }}</td>
                                            <td><span style="width:100px;"><span
                                                        class="badge-text badge-text-small {{ $admin->active ? 'success' : 'danger' }}">{{ $admin->active ? 'فعال' : 'غیرفعال' }}</span></span>
                                            </td>
                                            <td class="td-actions">
                                                <a href="{{ route('admins.edit', $admin->id) }}" title="ویرایش"><i class="la la-edit edit"></i></a>
                                                <form action="{{ route('admins.destroy', $admin->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('آیا از حذف این ادمین اطمینان دارید؟');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" style="background: none; border: none; padding: 0; cursor: pointer;" title="حذف">
                                                        <i class="la la-close delete"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">هیچ ادمینی یافت نشد.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Pagination Footer -->
                    @if($admins->hasPages())
                        <div class="widget-footer text-center">
                            {{ $admins->links() }}
                        </div>
                    @endif
                </div>
                <!-- End Hover -->
            </div>
        </div>
        <!-- End Row -->
    </div>
@endsection
