@extends('commercial.layout')
@section('title', 'Foc List')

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
                        <a href="#"> Import </a>
                    </li>
                    <li>
                        <a href="#">Foc</a>
                    </li>
                    <li class="active">Entry List</li>
                    <li class="top-nav-btn">
                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="FOC Manual Guideline"  class="booking-manual btn btn-sm btn-success text-white"><i class="las la-laptop-code"></i> FOC Guideline</a>
                </li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <foc-entry-list :data="{{ json_encode($data) }}" />
        </div>
    </div>
    <!--main-content-->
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
                <iframe src="{{ asset('assets/files/manual/commercial-foc.pdf')}}" width="100%" height="100%" style="height: calc(98vh);"></iframe>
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
