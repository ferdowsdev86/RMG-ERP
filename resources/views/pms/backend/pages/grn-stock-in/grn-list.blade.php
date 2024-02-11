@extends('pms.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css">
    .list-unstyled .ratings {
        display: none;
    }
</style>
@include('yajra.css')
@endsection
@section('main-content')

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="{{  route('pms.dashboard') }}">{{ __('Home') }}</a>
                </li>
                <li>
                    <a href="#">PMS</a>
                </li>
                <li class="active">{{__($title)}}</li>
                <li class="top-nav-btn">
                    {{--<a href="{{ route('pms.grn.grn-process.index') }}" class="btn btn-danger btn-sm"><i class="las la-arrow-left"></i> Back</a>--}}
                </li>
            </ul><!-- /.breadcrumb -->
        </div>

        <div class="page-content">
            <div class="panel panel-info mt-2 p-2">
                @include('yajra.datatable')
            </div>
        </div>
    </div>
</div>

<div class="modal" id="POdetailsModel">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Purchase Order</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="body">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection
@section('page-script')
@include('yajra.js')
<script>
function showGRNPODetails(element) {
    var modalTitle = element.attr('data-title');
    $.ajax({
        url: element.attr('data-src'),
        type: 'get',
        dataType: 'json',
        data: '',
    })
    .done(function(response) {
        if (response.result=='success') {
            $('#POdetailsModel').find('#body').html(response.body);
            $('#POdetailsModel').find('.modal-title').html(modalTitle);
            $('#POdetailsModel').modal('show');
        }
    })
    .fail(function(response){
        notify('Something went wrong!','error');
    });
}
function getGrnItem(grn_id)
{
    $.ajax({
        url: "{{url('pms/grn-item')}}/"+grn_id,
        type: 'GET'
    })
    .done(function(response) {
        if(response.status === 'success')
        {
            $.dialog({
                title: "Journal Voucher #"+response.value.code,
                content: "url:{{ url('accounting/entries') }}/"+response.value.id+"?short-details",
                animation: 'scale',
                columnClass: 'col-md-12',
                closeAnimation: 'scale',
                backgroundDismiss: true
            });
        }else{
            $.notify(response.message,response.status);
        }
        
    })
    .fail(function(response){
        notify('Something went wrong!','error');
    });
}
function ShowTransactionSource(id) {
        $.dialog({
            title: 'Transaction Source',
            content: 'url:{{ url('accounting/entries') }}/'+id+'?source',
            animation: 'scale',
            columnClass: 'medium',
            closeAnimation: 'scale',
            backgroundDismiss: true,
        });
    }
</script>
@endsection
