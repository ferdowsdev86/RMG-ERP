@extends('pms.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | Requistion Delivery')
@section('page-css')
<style type="text/css">

</style>
@endsection
@section('main-content')

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="{{  route('pms.dashboard') }}">{{ __('Home') }}</a>
                </li>
                <li>
                    <a href="#">PMS</a>
                </li>
                <li class="active">Requistion Delivery</li>
            </ul>
        </div>
        @include('inc/message')
        <requistion-delivery :attributes="{{ json_encode($data) }}"  />
    </div>
</div>
@endsection
@section('page-script')
<script>
$(document).ready(function(){
    $('body').addClass('sidebar-main');
});
</script>
@endsection
