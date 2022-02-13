@extends('commercial.layout')
@section('title', 'CnF Agent Contact')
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
                <li class="active"> Cnf Agent Contact </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')
        <cnf-agent-contact :agent="{{ json_encode($agent) }}" :dbdata="{{ json_encode($cnfAgent) }}"/>

    </div>
</div>

@push('js')
    <script type="text/javascript">
    
    </script>
@endpush
@endsection