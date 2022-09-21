@extends('commercial.layout')
@section('title', 'Warehouse')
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
                <li class="active">Warehouse</li>
            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')
       
        <warehouse-setup  :attributes="{{ json_encode($data) }}" />

    </div>
</div>

@push('js')
    <script type="text/javascript">
    
    </script>
@endpush
@endsection
