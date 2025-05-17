@extends('commercial.layout')
@section('title', 'Consignment Data View')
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
                    <li class="active"> Consignment Data View</li>
                    <li class="top-nav-btn">
                        <a class="btn btn-sm btn-primary" data-toggle="tooltip" data-placement="top" title="Consignment Data List" data-original-title="Consignment Data List" href="{{ url('commercial/import/local_chalan/list') }}">
                            <i class="las la-list"></i>
                        </a>
                    </li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <consignment-data-dispatch :data="{{ json_encode($data) }}"/>
        </div>
    </div><!--main-content-->
@push('js')
    <script type="text/javascript">
    </script>
@endpush
@endsection
