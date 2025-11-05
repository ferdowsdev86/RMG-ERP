@extends('hr.layout')
@section('title', 'Attendance Re-generate')
@section('main-content')
@push('css')
    <style>
        
    </style>
@endpush
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Human Resource</a>
                </li>
                <li>
                    <a href="{{ url('hr/operation/support-process') }}">Operation</a>
                </li>
                <li class="active capitalize">Attendance Re-generate</li>
                <li class="top-nav-btn">
                    <a class="btn btn-outline-primary btn-sm pull-right" href="{{ url('hr/operation/support-process') }}"><i class="las la-sync-alt"></i> Process Activity</a>
                </li>
            </ul><!-- /.breadcrumb -->
        </div>

        <div class="pages">
            <att-re-generate :attributes="{{ json_encode($data) }}" ></att-re-generate>
        </div>
    </div>
</div>

@endsection
