@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$data['title'])

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        @include('inc/message')
        <general-budget-report :attrs='@json($data)'></general-budget-report>
    </div>
</div>
@endsection

@push('js')
<script type="text/javascript">
$(document).ready(function(){
    $('body').addClass('sidebar-main');
});
</script>
@endpush