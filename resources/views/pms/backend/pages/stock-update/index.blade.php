@extends('pms.backend.layouts.master-layout')
@section('title', 'Stock Update')

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        @include('inc/message')
        <pms-stock-update :attributes="{{ json_encode($data) }}"  />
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
