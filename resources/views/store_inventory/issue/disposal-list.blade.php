@extends('store_inventory.layout')
@section('title', 'Store Issue Disposal List')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Store Inventory</a>
                </li>
                <li>
                    <a href="#"> Issue</a>
                </li> 
                <li class="active"> Disposal List </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')
        <store-inv-issue-disposal-list>
    </div>
</div>

@push('js')
    <script type="text/javascript">
    
    </script>
@endpush
@endsection