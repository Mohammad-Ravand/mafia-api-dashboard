@extends('admin.layouts.admin')

@section('content')
    <div class="container-fluid">
        <x-admin.begin-header title="داشبورد">
            <x-slot name="tools">
                <a class="btn btn-gradient-01" href="#">افزودن ابزارک</a>
            </x-slot>
        </x-admin.begin-header>
    </div>
@endsection
