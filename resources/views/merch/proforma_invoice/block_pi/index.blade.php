@extends('merch.layout')
@section('title', 'Block PI')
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
                    <a href="#">PI</a>
                </li>
                <li class="active">Block PI</li>
                <li class="top-nav-btn">
                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Block PI Guideline"  class="pi-manual btn btn-sm btn-success text-white"><i class="las la-laptop-code"></i> Block PI Guideline</a>
                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="PI List"  class="btn btn-sm btn-primary text-white" href="{{ url('merch/proforma_invoice') }}"><i class="las la-list"></i> PI List</a>
                </li>
            </ul><!-- /.breadcrumb -->

        </div>

        @include('inc/message')
        <merchandising-block-pi :data="{{ json_encode($data) }}" />
    </div>
</div>
<div class="modal right fade" id="right_modal_item" tabindex="-1" role="dialog" aria-labelledby="right_modal_item">
  <div class="modal-dialog modal-lg right-modal-width" role="document" > 
    <div class="modal-content">
      <div class="modal-header">
        <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
          <i class="las la-chevron-left"></i>
        </a>
        <h5 class="modal-title right-modal-title text-center" id="modal-title-right"> &nbsp;Block PI Manual Guideline </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="modal-content-result" id="content-result">
            <iframe src="{{ asset('assets/files/manual/block-pi-and-approval.pdf')}}" width="100%" height="100%" style="height: calc(98vh);"></iframe>
        </div>

      </div>
      
    </div>
  </div>
</div>
@endsection
@push('js')
<script>
    $(document).on('click', '.pi-manual', function() {
        $('#right_modal_item').modal('show');
        $('#modal-title-right').html();     
    });
</script>
@endpush