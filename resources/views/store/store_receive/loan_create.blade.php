@extends('store.layout')
@section('title', 'Create Loan Receive')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Store</a>
                </li>
                <li>
                    <a href="#">Loan Receive</a>
                </li>
                <li class="active"> Create</li>
                <li class="top-nav-btn">
                    <a href="{{ url('/store/loan-receive')}}" class="btn view no-padding" data-toggle="tooltip" data-placement="top" title="" data-original-title="Store Loan Receive List">
                        <i class="las la-list"></i>
                    </a>
                </li>
            </ul>
        </div>
        <div class="page-content"> 
            <store-loan-receive-create :attributes="{{ json_encode($data)}}"></store-loan-receive-create>
        </div><!-- /.page-content -->
    </div>
</div>

@push('js')
    <script type="text/javascript">
        $(document).on('keypress', function(e) {
            var that = document.activeElement;
            if( e.which == 13 ) {
                if($(document.activeElement).attr('type') == 'submit'){
                    return true;
                }else{
                    e.preventDefault();
                }
            }            
        });
    </script>
@endpush
@endsection