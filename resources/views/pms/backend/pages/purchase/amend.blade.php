@extends('pms.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$data['title'])


@section('main-content')
<div class="main-content">
    <div class="main-content-inner">

        @include('inc/message')
        <pms-po-amend :attributes="{{ json_encode($data) }}"  />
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
