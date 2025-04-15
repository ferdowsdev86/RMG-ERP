@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | CWIP To Asset')
@section('page-css')

@endsection
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        @include('inc/message')
        <cwip-to-asset-report />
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
