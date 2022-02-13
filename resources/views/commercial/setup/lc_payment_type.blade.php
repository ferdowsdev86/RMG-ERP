@extends('commercial.layout')
@section('title', 'LC Payment Type')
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
                <li class="active"> LC Payment Type </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')
        <lc_payment_type :dbdata="{{ json_encode($lc_payment_type) }}"/>

    </div>
</div>

@push('js')
    <script type="text/javascript">
    
    </script>
@endpush
@endsection