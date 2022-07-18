@extends('commercial.layout')
@section('title', 'Consignment Data Edit')
@push('css')
    <style type="text/css">
    </style>
@endpush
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
                        <a href="#"> Import </a>
                    </li>
                    <li>
                        <a href="#">Consignment Data</a>
                    </li>
                    <li class="active"> Consignment Data Edit</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <consignment-data-edit :data="{{ json_encode($data) }}"/>
        </div>
    </div><!--main-content-->
@push('js')
    <script type="text/javascript">
    </script>
@endpush
@endsection
