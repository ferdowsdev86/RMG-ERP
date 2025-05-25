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
                    <a href="#">Booking</a>
                </li>
                <li class="active">Create</li>
                <!-- <li class="top-nav-btn">                
                    <a class="btn btn-sm btn-primary text-white" href="#" @click.prevent="showSupplierModal">
                        <i class="las la-plus"></i> Create New
                    </a>
                </li> -->
            </ul><!-- /.breadcrumb -->
        </div>
        
        <mcontrading-create-booking :attrs="{{ json_encode($data) }}">
    </div>
</div>
@endsection
<script>
jQuery(document).ready(function() {
    jQuery('.booking-list').addClass('menu-level active main-active');
    jQuery('.booking-list .create').addClass('active main-active');
});
</script>