@extends('commercial.layout')
@section('title', 'PI Forwarding Create List')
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
                    <a href="#"> Commercial </a>
                </li>
                <li>
                    <a href="#"> Import </a>
                </li>
                <li class="active"> PI Forwarding List</li>
            </ul><!-- /.breadcrumb -->
        </div>
        @include('inc/message')
        <pi-forwarding-list :attributes="{{ json_encode($data) }}"  />


    </div>
</div>

@push('head-script')
    @if (isset($roles))
    <meta name="roles" content="{{ json_encode($roles) }}">
    @endif
    @if (isset($permissions))
    <meta name="permissions" content="{{ json_encode($permissions) }}">
    @endif
@endpush
@endsection


@push('js')
<script type="text/javascript">
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
</script>
@endpush
