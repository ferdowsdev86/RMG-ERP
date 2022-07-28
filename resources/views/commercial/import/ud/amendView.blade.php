@extends('commercial.layout')
@section('title', 'UD Amend')
@section('main-content')
@push('css')
    <style>
       .modal-dialog{
        width: 1080px;
       }
        
        #example tr th:nth-child(8) input{
            width: 40px !important;
        }

       #example tr th:nth-child(10) input{
            width: 40px !important;
        }

    </style>
@endpush
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Commercial </a>
                </li> 
                <li>
                    <a href="#"> UD </a>
                </li>
                <li class="active"> Amend </li>
                <li class="top-nav-btn">
                    <a href="{{ url('commercial/import/ud/create')}}" type="button" class='btn btn-xs btn-primary text-white article-update' data-toggle="tooltip" data-placement="top" title="" data-original-title="Create Ud"><i class="ace-icon fa fa-plus bigger-120"></i></a>
                    <a href="{{ url('commercial/import/ud')}}" type="button" class='btn btn-xs btn-primary text-white article-update' data-toggle="tooltip" data-placement="top" title="" data-original-title="Ud List"><i class="ace-icon fa fa-list bigger-120"></i></a>
                </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')
        <ud-amend-view :data="{{ json_encode($data) }}" />

    </div>
</div>

@push('js')
    <script type="text/javascript">
    
    </script>
@endpush
@endsection
