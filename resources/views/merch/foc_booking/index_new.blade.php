@extends('merch.layout')
@section('title', 'Foc Tracking')
@push('css')
   <link href="{{ asset('css/vuetify.min.css') }}" rel="stylesheet">
@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Merchandising</a>
                </li>
                <li>
                    <a href="#">Foc Tracking</a>
                </li>
                <li class="active">List</li>
                <li class="style-notice-main active text-center" style="flex-grow: 1; text-align: center;">
                  <strong class="style-notice text-danger">
                  <i class="las la-quote-left"></i> New version released of style list. If you get any issue on this version <a class="text-primary" style="text-decoration: underline;" href="{{ url('merch/foc-tracking-old') }}">click here</a>
                  to show previous version <i class="las la-quote-right"></i>
                  </strong>
                </li>
                <li class="top-nav-btn">
                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="FOC Manual Guideline"  class="booking-manual btn btn-sm btn-success text-white"><i class="las la-laptop-code"></i> FOC Guideline</a>
                </li>
            </ul><!-- /.breadcrumb -->

        </div>

        @include('inc/message')
        <merchandising-foc-tracking-new :data="{{ json_encode($data) }}" />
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
            <iframe src="{{ asset('assets/files/manual/merchandising-foc.pdf')}}" width="100%" height="100%" style="height: calc(98vh);"></iframe>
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