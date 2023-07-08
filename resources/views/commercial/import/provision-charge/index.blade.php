@extends('commercial.layout')
@section('title', 'Import Provision Charge')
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
                <li class="active">Import Provision Charge</li>
            </ul><!-- /.breadcrumb -->
        </div>
        @include('inc/message')
        <import-provision-charge  :attributes="{{ json_encode($data) }}" />

    </div>
</div>

@push('js')
    <script type="text/javascript">

    </script>
@endpush
@endsection
