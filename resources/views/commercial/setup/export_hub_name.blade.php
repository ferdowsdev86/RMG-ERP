@extends('commercial.layout')
@section('title', 'Export Hub Name')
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
                <li class="active"> Export Hub Name </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')
        <export-hub-name :dbdata="{{ json_encode($export_hub_name) }}"/>

    </div>
</div>

@push('js')
    <script type="text/javascript">
    
    </script>
@endpush
@endsection