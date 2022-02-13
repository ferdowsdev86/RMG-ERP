@extends('commercial.layout')
@section('title', 'Cash Incentive Country')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Commercial </a>
                </li> 
                <li>
                    <a href="#"> Setup </a>
                </li>
                <li class="active"> Cash Incentive Country </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')
        <cash-incentive-country :country="{{ json_encode($country) }}" :dbdata="{{ json_encode($cashIncentiveCountry) }}">
        <cash-incentive-country />

    </div>
</div>

@push('js')
    <script type="text/javascript">
    
    </script>
@endpush
@endsection