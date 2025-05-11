@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | Monthly Update Profit & Loss Report')

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">

        @include('inc/message')
        <monthly-update-pf-report-ledger  :units="{{json_encode($units)}}"/>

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
