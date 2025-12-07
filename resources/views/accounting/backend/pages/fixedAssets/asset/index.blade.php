@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | Asset List')

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        @include('inc/message')
        <asset-list :attrs='@json($data)'></asset-list>
    </div>
</div>

@endsection

@section('page-script')
<script type="text/javascript">
$(document).ready(function(){
    $('body').addClass('sidebar-main');
});
</script>
@endsection
