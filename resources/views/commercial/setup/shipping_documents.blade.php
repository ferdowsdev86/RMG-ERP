@extends('commercial.layout')
@section('title', 'Shipping Documents')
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
                <li class="active">Shipping Documents</li>
            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')
       
        <shipping-documents  :attributes="{{ json_encode($data) }}" />

    </div>
</div>

@push('js')
    <script type="text/javascript">
    
    </script>
@endpush
@endsection
