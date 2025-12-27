@extends('admin.layouts.admin')

@section('content')

    <div class="page">
        <div class="container-fluid">
        <!-- Begin Page Header-->
        <div class="row">
            <div class="page-header">
                <div class="d-flex align-items-center">
                    <h2 class="page-header-title">بازی‌ها</h2>
                    <div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="ti ti-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{ route('games.index') }}">بازی‌ها</a></li>
                            <li class="breadcrumb-item active">ویرایش بازی</li>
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
                        <h4>ویرایش بازی</h4>
                    </div>
                    <div class="widget-body">
                        <form class="needs-validation" method="POST" action="{{ route('games.update', $game->id) }}" novalidate>
                            @csrf
                            @method('PUT')

                            <div class="form-group row mb-5">
                                <label class="col-lg-3 form-control-label">نام بازی <span class="text-danger">*</span></label>
                                <div class="col-lg-5">
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="نام بازی را وارد کنید" value="{{ old('name', $game->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row mb-5">
                                <label class="col-lg-3 form-control-label">کد بازی</label>
                                <div class="col-lg-5">
                                    <input type="text" class="form-control" value="{{ $game->code }}" disabled>
                                    <small class="form-text text-muted">کد بازی قابل تغییر نیست</small>
                                </div>
                            </div>

                            <div class="form-group row mb-5">
                                <label class="col-lg-3 form-control-label">وضعیت <span class="text-danger">*</span></label>
                                <div class="col-lg-5">
                                    <div class="mb-3">
                                        <div class="styled-radio">
                                            <input type="radio" value="1" {{ old('status', $game->status) == 1 ? 'checked' : '' }}
                                                name="status" id="game_radio_waiting">
                                            <label for="game_radio_waiting">در انتظار</label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="styled-radio">
                                            <input type="radio" value="2" {{ old('status', $game->status) == 2 ? 'checked' : '' }}
                                                name="status" id="game_radio_processing">
                                            <label for="game_radio_processing">در حال انجام</label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="styled-radio">
                                            <input type="radio" value="3" {{ old('status', $game->status) == 3 ? 'checked' : '' }}
                                                name="status" id="game_radio_ended">
                                            <label for="game_radio_ended">پایان یافته</label>
                                        </div>
                                    </div>
                                    @error('status')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row mb-5">
                                <label class="col-lg-3 form-control-label">زمان تورن (ثانیه) <span class="text-danger">*</span></label>
                                <div class="col-lg-5">
                                    <input type="number" name="turn_time" class="form-control @error('turn_time') is-invalid @enderror" placeholder="زمان تورن به ثانیه" value="{{ old('turn_time', $game->turn_time) }}" min="1" required>
                                    @error('turn_time')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row mb-5">
                                <label class="col-lg-3 form-control-label">تعداد بازیکن <span class="text-danger">*</span></label>
                                <div class="col-lg-5">
                                    <input type="number" name="player_count" class="form-control @error('player_count') is-invalid @enderror" placeholder="تعداد کل بازیکنان" value="{{ old('player_count', $game->player_count) }}" min="1" required>
                                    @error('player_count')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row mb-5">
                                <label class="col-lg-3 form-control-label">تعداد شهروند <span class="text-danger">*</span></label>
                                <div class="col-lg-5">
                                    <input type="number" name="citizen_count" class="form-control @error('citizen_count') is-invalid @enderror" placeholder="تعداد شهروندان" value="{{ old('citizen_count', $game->citizen_count) }}" min="0" required>
                                    @error('citizen_count')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row mb-5">
                                <label class="col-lg-3 form-control-label">تعداد مافیا <span class="text-danger">*</span></label>
                                <div class="col-lg-5">
                                    <input type="number" name="mafia_count" class="form-control @error('mafia_count') is-invalid @enderror" placeholder="تعداد مافیاها" value="{{ old('mafia_count', $game->mafia_count) }}" min="0" required>
                                    @error('mafia_count')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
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
