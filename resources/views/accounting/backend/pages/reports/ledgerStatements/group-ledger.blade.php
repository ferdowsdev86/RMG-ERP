@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | Account Group Wise Ledger')

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="{{  route('pms.dashboard') }}">{{ __('Home') }}</a>
                </li>
                <li><a href="#">PMS</a></li>
                <li class="active">Accounts</li>
                <li class="active">Account Group Wise Ledger</li>
            </ul>
        </div>

        @include('inc/message')
        <group-ledger :combined_cost_centers="{{ json_encode($combined_cost_centers) }}">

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
