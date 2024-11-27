@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | GRN List')

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        @include('inc/message')
        <cwip-grn-list />
    </div>
</div>

@endsection

@section('page-script')
<script src="{{ asset('assets/js/simple-print.min.js') }}"></script>
<script type="text/javascript">
$(document).ready(function(){
    $('body').addClass('sidebar-main');
});
</script>
@endsection
