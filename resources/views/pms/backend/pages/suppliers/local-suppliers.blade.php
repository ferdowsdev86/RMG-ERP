@extends('pms.backend.layouts.master-layout')

@section('title', 'PMS - Local Supplier List')

@section('page-css')
<style>
.custom-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.5); /* 50% opacity */
  z-index: 1040;
}
</style>
@endsection

@section('main-content')
<!-- WRAPPER CONTENT ----------------------------------------------------------------------------->
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
              <li>
                  <i class="ace-icon fa fa-home home-icon"></i>
                  <a href="{{  route('pms.dashboard') }}">{{ __('Home') }}</a>
              </li>
              <li><a href="#">PMS</a></li>
              <li class="active">Local Supplier List</li>
            </ul><!-- /.breadcrumb -->
        </div>
        <local-suppliers :attrs="{{ json_encode($data) }}"></local-suppliers>
    </div>
</div>
@endsection

@section('page-script')

@endsection
