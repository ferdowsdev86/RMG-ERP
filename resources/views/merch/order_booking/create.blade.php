@extends('merch.layout')
@section('title', 'Order Booking')
@section('main-content')
@push('css')

@endpush
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Merchandising</a>
                </li>
                <li>
                    <a href="#">Order Booking</a>
                </li>
                <li class="active">Create</li>
                <li class="top-nav-btn">
                    <!-- <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Booking Manual Guideline"  class="booking-manual btn btn-sm btn-success text-white"><i class="las la-laptop-code"></i> Booking Guideline</a>

                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Booking List"  class="btn btn-sm btn-primary text-white" href="{{ url('merch/order_po_booking') }}"><i class="las la-list"></i> List</a> -->
                    
                </li>
            </ul><!-- /.breadcrumb -->

        </div>

        <div class="page-content">
            <div class="row">
                <div class="col">
                  <ord-booking-create></ord-booking-create>
                </div>
                </div>
        </div><!-- /.page-content -->
    </div>
</div>
@endsection
@push('js')
<script>
    // $(document).on('click', '.booking-manual', function() {
    //     $('#right_modal_item').modal('show');
    //     $('#modal-title-right').html();     
    // });
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
</script>

@endpush