@extends('commercial.layout')
@section('title', 'Passbook Volume')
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
                <li class="active"> Passbook Volume </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')
        <passbook_volume :unit="{{ json_encode($unit) }}" :dbdata="{{ json_encode($passBookVolume) }}"/>

    </div>
</div>

@push('js')
    <script type="text/javascript">
    
    </script>
@endpush
@endsection