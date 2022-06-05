@extends('store.layout')
@section('title', 'Consumption')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Store </a>
                </li>
                <li>
                    <a href="#"> Report </a>
                </li> 
                <li class="active"> Consumption </li>
            </ul>
        </div>

        <div class="page-content"> 
            <div class="row">
                <div class="col-12">
                    <store-consumption-report :attributes="{{ json_encode($data) }}" />
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>


@push('js')
    <script type="text/javascript">
    
    </script>
@endpush
@endsection