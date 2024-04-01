@extends('store.layout')
@section('title', 'Store Loan Issue')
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
                    <a href="#"> Loan Issue </a>
                </li> 
                <li class="active"> Invoice </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')
        <store-loan-issue-show :dbdata="{{ json_encode($issue) }}" />

    </div>
</div>

@push('js')
    <script type="text/javascript">
    
    </script>
@endpush
@endsection