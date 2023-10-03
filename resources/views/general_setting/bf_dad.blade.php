@extends('general_setting.layout')
@section('title', 'B&F DAD')
@push('css')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}" media='screen,print'>
@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Global Setting</a>
                </li>
                <li>
                    <a href="#">B&F DAD</a>
                </li>

            </ul>
        </div>
        <bf-dad :attributes="{{ json_encode($data) }}" />
    </div>
</div>

@endsection

