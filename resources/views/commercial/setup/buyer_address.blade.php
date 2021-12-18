@extends('commercial.layout')
@section('title', 'Btb From Date')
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
                <li class="active"> Buyer Address </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')
        <buyer-address :buyer="{{ json_encode($buyer) }}" :country="{{ json_encode($country) }}" >
        <buyer-address/>

    </div>
</div>

@push('js')
    <script type="text/javascript">
    
    </script>
@endpush
@endsection