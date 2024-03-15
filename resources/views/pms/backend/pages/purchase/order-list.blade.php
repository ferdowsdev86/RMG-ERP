@extends('pms.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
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
            </ul>
        </div>

        <div class="page-content">
            <div class="">
                <div class="panel panel-info p-4">
                    @include('yajra.datatable')
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade bd-example-modal-lg" id="service_status_modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" style="font-weight: bold;"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="panel panel-info">
                    <input type="text" name="id" id="id">
                    <div class="form-group has-float-label has-required select-search-group">
                        <select id="status" name="status" class="form-control" required>
                            <option value="0">Initial</option>
                            <option value="1">Half Done</option>
                            <option value="2">Complete</option>
                        </select>
                        <label for="status">Service Status</label>
                    </div>
                    <div class="form-group has-float-label has-required select-search-group">
                        <textarea name="service_notes" id="service_notes" class="form-control"></textarea>
                        <label for="service_notes">Notes</label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger rounded" data-dismiss="modal"><i class="fa fa-times-circle"></i>{{ __('Close') }}</button>
                <button type="button" id="save-btn" class="btn btn-success rounded" data-dismiss="modal"><i class="fa fa-check-circle"></i>{{ __('Submit') }}</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
@include('yajra.js')
<script>
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
     function poActions(element){
        var content = element.html();
        element.html('<i class="las la-spinner la-spin"></i>').prop('disabled', true);
        $.confirm({
            title: "Confirm!",
            content: "<hr>Are you confirm to <strong>"+element.attr('title')+"</strong> ?",
            buttons: {
                yes: {
                    text: '<i class="la la-check"></i>&nbsp;Confirm',
                    btnClass: 'btn-blue',
                    action: function(){
                        $.ajax({
                            url: element.attr('data-src'),
                            type: 'GET',
                            dataType: 'json',
                            data: {},
                        })
                        .done(function(response) {
                            if(response.success){
                                toastr.success(response.message);
                                reloadDatatable();
                            }else{
                                toastr.error(response.message);
                                element.html(content).prop('disabled', false);
                            }
                        })
                        .fail(function(response) {
                            var errors = '<ul class="pl-2">';
                            $.each(response.responseJSON.errors, function(index, val) {
                                errors += "<li class='text-white'>"+val[0]+"</li>";
                            });
                            errors += '</ul>';
                            toastr.error(errors);

                            element.html(content).prop('disabled', false);
                        });
                    }
                },
                no: {
                    text: '<i class="la la-times"></i>&nbsp;Close',
                    btnClass: 'btn-dark',
                    action: function(){
                        element.html(content).prop('disabled', false);
                    }
                }
            }
        });
     }

    $(document).on('click','.service_stage',function(){
        const id     = $(this).data('id');
        const code   = $(this).data('po');
        const status = $(this).data('status');
        $('#service_status_modal #id').val(id);
        $('#service_status_modal #status').val(status).trigger("change");
        $('#service_status_modal').modal({
            keyboard: false,
            backdrop: 'static',
        });
        $('#service_status_modal .modal-title').text('Update '+code + ' Service Status');
    });
</script>
@endsection
