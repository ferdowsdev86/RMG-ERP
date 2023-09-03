@extends('production.layout')
@section('title', 'Line Loading Plan')
@section('main-content')
@push('css')
    <style>
        
    </style>
@endpush
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Production Tracking</a>
                </li>
                <li class="active">Line Loading Plan</li>
                <li class="top-nav-btn">
                    
                    <a class="btn btn-sm btn-success text-white line-file-upload"><i class="las la-file-excel"></i> Upload File</a>
                </li>
            </ul><!-- /.breadcrumb -->
        </div>
        <div class="page-content">
            
        </div><!-- /.page-content -->
        {{-- modal --}}
        <div class="modal fade apps-modal" id="file-details" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="max-height: 265px;width: 400px;left: 25%;top: 0px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;">
                    
                    <div class="panel">
                        <div class="panel-heading">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                            <h4 class="font-weight-bold text-left mt-2">Line loading file upload</h4>
                        </div>
                        <div class="panel-body">
                            <form class="form-horizontal needs-validation form" id="fileProcess" method="post" enctype="multipart/form-data" novalidate="novalidate"> 
                                {{ csrf_field() }}
                                <div class="alert alert-danger alert-dismissible" role="alert" id="alert-section" style="display:none;"><button type="button" class="close text-black" data-dismiss="alert" aria-label="Close" style="top:0"><span aria-hidden="true">&times;</span></button> <p id="alert-message"></p></div>
                                <div class="row justify-content-center">
                                    <div class="col">
                                        <div class="form-group has-float-label select-search-group has-required">
                                            {{ Form::select('unit', $unitList, null, ['placeholder'=>'Select Unit Name', 'id'=>'unit', 'class'=> 'form-control', 'required'=>'required']) }}  
                                            <label for="unit"> Unit Name </label>
                                            <div class="invalid-feedback">
                                              Please select unit!
                                           </div>
                                        </div>
                                        <div class="form-group has-required file-zone">
                                            <label  for="file"> File </label>
                                            <input type="file" name="file" class="file-type-validation" data-file-allow='["csv", "txt", "xlsx", "xls"]' autocomplete="off" required />
                                            <div class="invalid-feedback" role="alert">
                                                <strong>Select a file</strong>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary" id="upload" type="button">
                                                <i class="fa fa-check bigger-110"></i> Upload
                                            </button>
                                            
                                        </div> 
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div> 
                </div>
            </div>
        </div>
    </div>
</div>
@push('js')
<script type="text/javascript">
    var url = window.location.origin;
    $(document).on('click','.line-file-upload', function(){
        $('#file-details').modal('show');
    });
    $('#fileProcess').submit(function(e) {
        e.preventDefault();
        $("#alert-section").hide();
        let formData = new FormData(this);
        $(".app-loader").show();
        $.ajax({
            type:'POST',
            url: url+"/production-tracking/line-loading-plan-import",
            data: formData,
            contentType: false,
            processData: false,
            success: (response) => {
                $(".app-loader").hide();
                if(response.type === 'success'){
                    $.notify('Successfully file Upload', 'success');
                    location.reload();
                }else{
                    $("#alert-message").html(response.message);
                    $("#alert-section").show();
                }
            },
            error: function (jqXHR, exception) {
                var msg = '';
                if (jqXHR.status === 0) {
                    msg = 'Not connect.\n Verify Network.';
                } else if (jqXHR.status == 404) {
                    msg = 'Requested page not found. [404]';
                } else if (jqXHR.status == 500) {
                    msg = 'Internal Server Error [500].';
                } else if (exception === 'parsererror') {
                    msg = 'Requested JSON parse failed.';
                } else if (exception === 'timeout') {
                    msg = 'Time out error.';
                } else if (exception === 'abort') {
                    msg = 'Ajax request aborted.';
                } else {
                    msg = 'Uncaught Error.\n' + jqXHR.responseText;
                }
                $(".app-loader").hide();
                $("#alert-message").html(msg);
                $("#alert-section").show();
            }
       });
    });
</script>
@endpush
@endsection
