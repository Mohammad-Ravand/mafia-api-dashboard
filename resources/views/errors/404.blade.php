@extends('layouts.error')

@section('content')
    <div class="error-container mx-auto text-center">
        <h1>404</h1>
        <h2>صفحه مورد نظر پیدا نشد! </h2>
        <p>اما ما صفحات زیادی برای دیدن شما داریم.</p>
        <a href="{{ route("dashboard") }}" class="btn btn-shadow">
            برگشت به عقب
        </a>
    </div>
@endsection
