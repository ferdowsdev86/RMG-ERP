@extends('commercial.layout')
@section('title', 'Courier Service Name')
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
                <li class="active"> Courier Service Name </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')
        <courier-service-name :dbdata="{{ json_encode($courier_service_name) }}"/>

    </div>
</div>

@push('js')
    <script type="text/javascript">
    
    </script>
@endpush
@endsection