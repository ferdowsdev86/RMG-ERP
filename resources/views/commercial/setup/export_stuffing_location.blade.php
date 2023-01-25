@extends('commercial.layout')
@section('title', 'Export Delivery Address')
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
                <li class="active">Stuffing Location</li>
            </ul><!-- /.breadcrumb -->
        </div>
        @include('inc/message')

        <export-stuffing-location />

    </div>
</div>

@push('js')
    <script type="text/javascript">

    </script>
@endpush
@endsection
