@extends('admin.layouts.admin')

@section('content')
    <div class="container-fluid">
        <!-- Begin Page Header-->
        <div class="row">
            <div class="page-header">
                <div class="d-flex align-items-center">
                    <h2 class="page-header-title"> سناریوها</h2>
                    <div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i
                                        class="ti ti-home"></i></a></li>
                            <li class="breadcrumb-item active">سناریو ها </li>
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
                        <h4>لیست سناریو ها</h4>
                        <div class="ml-auto">
                            <a href="{{ route('scenarios.create') }}" class="btn btn-gradient-01">ایجاد سناریو جدید</a>
                        </div>
                    </div>
                    <div class="widget-body">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th> ایدی</th>
                                        <th>نام </th>
                                        <th><span style="width:100px;">وضعیت</span></th>
                                        <th>تنظیمات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($scenarios as $scenario)
                                        <tr>
                                            <td><span class="text-primary">{{ $scenario->id }}</span></td>
                                            <td>{{ $scenario->name }}</td>
                                            <td><span style="width:100px;"><span
                                                        class="badge-text badge-text-small {{ $scenario->active ? 'success' : 'danger' }}">{{ $scenario->active ? 'فعال' : 'غیرفعال' }}</span></span>
                                            </td>
                                            <td class="td-actions">
                                                <a href="{{ route('scenarios.edit', $scenario->id) }}"><i class="la la-edit edit"></i></a>
                                                <a href="{{ route('scenarios.destroy', $scenario->id) }}"><i class="la la-close delete"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Pagination Footer -->
                    @if($scenarios->hasPages())
                        <div class="widget-footer text-center">
                            {{ $scenarios->links() }}
                        </div>
                    @endif
                </div>
                <!-- End Hover -->
            </div>
        </div>
        <!-- End Row -->
    </div>
@endsection
