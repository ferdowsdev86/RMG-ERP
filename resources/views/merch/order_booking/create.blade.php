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
                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Booking Manual Guideline"  class="booking-manual btn btn-sm btn-success text-white"><i class="las la-laptop-code"></i> Booking Guideline</a>

                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Booking List"  class="btn btn-sm btn-primary text-white" href="{{ url('merch/order_po_booking') }}"><i class="las la-list"></i> List</a>
                    
                </li>
            </ul><!-- /.breadcrumb -->

        </div>

        <div class="page-content">
            <div class="row">
                <div class="col">
                  <ord-booking-create :attributes="{{ json_encode($data) }}"></ord-booking-create>
                </div>
                </div>
        </div><!-- /.page-content -->
    </div>
</div>
<div class="modal right fade" id="right_modal_item" tabindex="-1" role="dialog" aria-labelledby="right_modal_item">
  <div class="modal-dialog modal-lg right-modal-width" role="document" > 
    <div class="modal-content">
      <div class="modal-header">
        <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
          <i class="las la-chevron-left"></i>
        </a>
        <h5 class="modal-title right-modal-title text-center" id="modal-title-right"> &nbsp;Booking Manual Guideline </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="modal-content-result" id="content-result">
            <iframe src="{{ asset('assets/files/manual/booking.pdf')}}" width="100%" height="100%" style="height: calc(98vh);"></iframe>
        </div>

      </div>
      
    </div>
  </div>
</div>
@endsection
@push('js')
<script>
    $(document).on('click', '.booking-manual', function() {
        $('#right_modal_item').modal('show');
        $('#modal-title-right').html();     
    });
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
</script>

@endpush