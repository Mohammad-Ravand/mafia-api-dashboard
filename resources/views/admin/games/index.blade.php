@extends('admin.layouts.admin')

@section('content')
    <div class="container-fluid">
        <!-- Begin Page Header-->
        <div class="row">
            <div class="page-header">
                <div class="d-flex align-items-center">
                    <h2 class="page-header-title">بازی‌ها</h2>
                    <div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i
                                        class="ti ti-home"></i></a></li>
                            <li class="breadcrumb-item active">بازی‌ها</li>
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
                        <h4>لیست بازی‌ها</h4>
                        <div class="ml-auto">
                            <a href="{{ route('games.create') }}" class="btn btn-gradient-01">ایجاد بازی جدید</a>
                        </div>
                    </div>
                    <div class="widget-body">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>ایدی</th>
                                        <th>نام</th>
                                        <th>کد بازی</th>
                                        <th>وضعیت</th>
                                        <th>زمان تورن</th>
                                        <th>تعداد بازیکن</th>
                                        <th>تعداد شهروند</th>
                                        <th>تعداد مافیا</th>
                                        <th>تنظیمات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($games as $game)
                                        <tr>
                                            <td><span class="text-primary">{{ $game->id }}</span></td>
                                            <td>{{ $game->name }}</td>
                                            <td><code>{{ $game->code }}</code></td>
                                            <td>
                                                @if($game->status == 1)
                                                    <span class="badge-text badge-text-small warning">در انتظار</span>
                                                @elseif($game->status == 2)
                                                    <span class="badge-text badge-text-small info">در حال انجام</span>
                                                @else
                                                    <span class="badge-text badge-text-small success">پایان یافته</span>
                                                @endif
                                            </td>
                                            <td>{{ $game->turn_time }} ثانیه</td>
                                            <td>{{ $game->player_count }}</td>
                                            <td>{{ $game->citizen_count }}</td>
                                            <td>{{ $game->mafia_count }}</td>
                                            <td class="td-actions">
                                                <a href="{{ route('games.edit', $game->id) }}"><i class="la la-edit edit"></i></a>
                                                <form action="{{ route('games.destroy', $game->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('آیا مطمئن هستید؟');">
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
                    @if($games->hasPages())
                        <div class="widget-footer text-center">
                            {{ $games->links() }}
                        </div>
                    @endif
                </div>
                <!-- End Hover -->
            </div>
        </div>
        <!-- End Row -->
    </div>
@endsection
