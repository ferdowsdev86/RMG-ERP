@extends('pms.backend.layouts.master-layout')

@section('title', config('app.name', 'laravel'). ' | '.$title)

@section('page-css')

@endsection

@section('main-content')
<!-- WRAPPER CONTENT ----------------------------------------------------------------------------->
<div class="main-content">
    <div class="main-content-inner">
        @include('inc/message')
        <iou-monitoring :iou_limit_edit="{{ json_encode($iou_limit_edit) }}"  />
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

