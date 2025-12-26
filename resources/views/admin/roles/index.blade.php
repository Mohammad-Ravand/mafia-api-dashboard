@extends('admin.layouts.admin')

@section('content')
    <div class="container-fluid">
        <!-- Begin Page Header-->
        <div class="row">
            <div class="page-header">
                <div class="d-flex align-items-center">
                    <h2 class="page-header-title">نقش‌ها</h2>
                    <div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i
                                        class="ti ti-home"></i></a></li>
                            <li class="breadcrumb-item active">نقش‌ها</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Page Header -->
        <div class="row">
            <div class="col-xl-12">
                <!-- Hover -->
                <div class="widget has-shadow">
                    <div class="widget-header bordered no-actions d-flex align-items-center">
                        <h4>لیست نقش‌ها</h4>
                        <div class="ml-auto">
                            <a href="{{ route('roles.create') }}" class="btn btn-gradient-01">ایجاد نقش جدید</a>
                        </div>
                    </div>
                    <div class="widget-body">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>ایدی</th>
                                        <th>نام</th>
                                        <th>نوع</th>
                                        <th><span style="width:100px;">وضعیت</span></th>
                                        <th>تنظیمات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($roles as $role)
                                        <tr>
                                            <td><span class="text-primary">{{ $role->id }}</span></td>
                                            <td>{{ $role->name }}</td>
                                            <td>{{ $role->type?->label() ?? 'نامشخص' }}</td>
                                            <td><span style="width:100px;"><span
                                                        class="badge-text badge-text-small {{ $role->active ? 'success' : 'danger' }}">{{ $role->active ? 'فعال' : 'غیرفعال' }}</span></span>
                                            </td>
                                            <td class="td-actions">
                                                <a href="{{ route('roles.edit', $role->id) }}"><i class="la la-edit edit"></i></a>
                                                <form action="{{ route('roles.destroy', $role->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('آیا مطمئن هستید؟');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" style="background:none;border:none;padding:0;cursor:pointer;">
                                                        <i class="la la-close delete"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Pagination Footer -->
                    @if($roles->hasPages())
                        <div class="widget-footer text-center">
                            {{ $roles->links() }}
                        </div>
                    @endif
                </div>
                <!-- End Hover -->
            </div>
        </div>
        <!-- End Row -->
    </div>
@endsection
