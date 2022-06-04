@extends('store.layout')
@section('title', 'Store Recieve')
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
                    <a href="#"> Receive </a>
                </li> 
                <li class="active"> Invoice </li>
                <li class="top-nav-btn">
                    
                </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')
        <store-recieve-show :dbdata="{{ json_encode($receive) }}" />

    </div>
</div>

@push('js')
    <script type="text/javascript">
    
    </script>
@endpush
@endsection