@extends('merch.layout')
@section('title', 'Sample Requisition')
@section('main-content')
    @push('css')
    <style>

    </style>
    @endpush

    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Merchandising</a>
                    </li>
                    <li>
                        <a href="#">Sample</a>
                    </li>
                    <li class="active">New Requisition</li>
                </ul><!-- /.breadcrumb -->

            </div>
            @include('inc/message')
            @isset($data['split'])
                <sample-requisition-split :attributes='@json($data)' />
            @else 
                <sample-requisition-create :attributes='@json($data)' />
            @endisset
            
        </div>
    </div>
    @push('js')
    <script type="text/javascript">
        
    </script>
    @endpush
@endsection
