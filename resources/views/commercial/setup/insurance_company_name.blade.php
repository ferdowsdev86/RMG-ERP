@extends('commercial.layout')
@section('title', 'Insurance Company Name')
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
                <li class="active"> Insurance Company Name </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')
        <insurance-company-name :dbdata="{{ json_encode($insurance_company_name) }}"/>

    </div>
</div>

@push('js')
    <script type="text/javascript">
    
    </script>
@endpush
@endsection