@extends('commercial.layout')
@section('title', 'Consignment on High Seas')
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
                        <a href="#">Import Data Update</a>
                    </li>
                    <li class="active">Consignment on High Seas</li>
                    <li class="top-nav-btn">
                        <a class="btn btn-sm btn-primary" data-toggle="tooltip" data-placement="top" title="Consignment Data List" data-original-title="High Seas/Port List" href="{{ url('comm/import/import-data-update/consignment/list') }}">
                            <i class="las la-list"></i>
                        </a>
                    </li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <consignment-on-high-seas :data="{{ json_encode($data) }}"/>
        </div>
    </div><!--main-content-->
@push('js')
    <script type="text/javascript">
    </script>
@endpush
@endsection
