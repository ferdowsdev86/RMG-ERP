@extends('mcontrading.layout')
@section('title', 'MCON Trading')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">MCON Trading</a>
                </li>
                <li>
                    <a href="#">Contact</a>
                </li>
                <li class="active">Supplier</li>
                <!-- <li class="top-nav-btn">                
                    <a class="btn btn-sm btn-primary text-white" href="#" @click.prevent="showSupplierModal">
                        <i class="las la-plus"></i> Create New
                    </a>
                </li> -->
            </ul><!-- /.breadcrumb -->
        </div>
        
        <mcontrading-supplier></mcontrading-supplier>
    </div>
</div>
@endsection