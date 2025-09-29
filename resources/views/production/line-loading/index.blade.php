@extends('production.layout')
@section('title', 'Line Loading Plan')
@section('main-content')
@push('css')
    <style>
        
    </style>
@endpush
@php
    $csrf_token = csrf_field();
@endphp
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
                    @if (Auth::user()->hasRole('Super Admin') || Auth::user()->hasPermissionTo('Delete Production Plan'))
                        <a class="btn btn-sm btn-danger text-white line-plan-delete mr-5"><i class="las la-trash"></i> Delete Plan</a>
                    @endif
                    <a class="btn btn-sm btn-success text-white line-file-upload"><i class="las la-file-excel"></i> Upload File</a>
                </li>
            </ul><!-- /.breadcrumb -->
        </div>
        <div class="page-content">
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-3">
                        <div class="card-body">
                            <form class="form-horizontal form" id="planDataForm" method="get">
                                <div class="row px-3 filter-items-mobile" style="display: grid; grid-template-columns: repeat(9, 1fr);">
                                    <div class="col pb-0">
                                        <div class="form-group mb-0 has-float-label">
                                            <input type="month" name="month" id="plan_month_year" class="form-control" value="{{ request()->has('month') && !is_null(request()->month) ? request()->month : '' }}"> 
                                            <label for="plan_month_year">Production Month</label>
                                        </div>
                                    </div>
                                    <div class="col pb-0">
                                        <div class="form-group cust-form-elements">
                                            <!-- <label for="unit">Unit</label> -->
                                            <select class="form-control" name="unit" id="unit" style="line-height: 18px;">
                                                <option selected="" disabled="">Select an Unit</option>
                                                @foreach ($unitList as $value => $label )
                                                    <option value="{{ $value }}" {{ request()->has('unit') && request()->unit == $value ? 'selected' : '' }}>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col pb-0">
                                        <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                            <input type="text" name="style" id="style" class="form-control" placeholder="Enter Style No." value="{{ request()->has('style') && !is_null(request()->style) ? request()->style : '' }}">
                                            <label for="style">Style</label>
                                        </div>
                                    </div>
                                    <div class="col pb-0">
                                        <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                            <input type="text" name="order" id="order" class="form-control" placeholder="Enter Order Code" value="{{ request()->has('order') && !is_null(request()->order) ? request()->order : '' }}">
                                            <label for="order">Order</label>
                                        </div>
                                    </div>
                                    <div class="col pb-0">
                                        <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                            <input type="text" name="po" id="po" class="form-control" placeholder="Enter PO No." value="{{ request()->has('po') && !is_null(request()->po) ? request()->po : '' }}">
                                            <label for="po">PO</label>
                                        </div>
                                    </div>
                                    <div class="col pb-0">
                                        <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                            <input type="text" name="color" id="color" class="form-control" placeholder="Enter Color" value="{{ request()->has('color') && !is_null(request()->color) ? request()->color : '' }}">
                                            <label for="color">Color</label>
                                        </div>
                                    </div>
                                    <div class="col pb-0">
                                        <div class="d-flex gap-2 flex-wrap">
                                            <div class="form-check form-check-inline form-group" style="margin-bottom: 0px;">
                                                <input type="radio" id="database-1" name="database" class="form-check-input text-primary me-2"
                                                    value="monthly" {{ request()->input('database', 'monthly') === 'monthly' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="database-1"> Monthly </label>
                                            </div>
                                            <div class="form-check form-check-inline form-group" style="margin-bottom: 0px;">
                                                <input type="radio" id="database-2" name="database" class="form-check-input text-success me-2"
                                                    value="weekly" {{ request()->input('database') === 'weekly' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="database-2"> Weekly </label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col pb-0">
                                        <div class="d-flex gap-2 flex-wrap">
                                            <div class="form-check form-check-inline form-group" style="margin-bottom: 0px;">
                                                <input type="radio" id="pattern-2" name="pattern" class="form-check-input text-success me-2"
                                                    value="simple" {{ request()->input('pattern') === 'simple' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="pattern-2"> Simple </label>
                                            </div>
                                            <div class="form-check form-check-inline form-group" style="margin-bottom: 0px;">
                                                <input type="radio" id="pattern-1" name="pattern" class="form-check-input text-primary me-2"
                                                    value="extended" {{ request()->input('pattern', 'extended') === 'extended' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="pattern-1"> Extended </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col pb-0">
                                        <div class="form-group mb-0 text-center pull-right custom-btn-mobile">
                                            <button type="submit" class="btn btn-primary">Generate</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="card ">
                        <div class="p-4 pb-2 border-bottom d-flex justify-content-between">
                            <h4 class="card-title" style="margin-bottom: 0px;">Production Plan</h4>
                        </div>
                        <div class="card-body">
                            
                                <div id="planDataTable">
                                    @if (request()->has('pattern') && request()->pattern == 'simple')
                                        @include('production.line-loading.partials.plan-data')
                                    @endif
                                    @if (request()->has('pattern') && request()->pattern == 'extended')
                                        @include('production.line-loading.partials.extended-plan')
                                    @endif
                                </div>
                            
                        </div>
                    </div>
                    
                </div>
            </div>
            
        </div><!-- /.page-content -->
        {{-- modal --}}
        <div class="modal fade apps-modal" id="plan-delete-form" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="max-height: 265px;width: 400px;left: 25%;top: 0px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;">
                    
                    <div class="panel">
                        <div class="panel-heading">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                            <h4 class="font-weight-bold text-left mt-2">Line loading Plan Delete</h4>
                        </div>
                        <div class="panel-body">
                            <form class="form-horizontal needs-validation form" id="deleteProcess" method="post" enctype="multipart/form-data" novalidate="novalidate"> 
                                {{ $csrf_token }}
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

                                        <div class="form-group has-float-label select-search-group has-required">
                                            <input type="month" name="month" class="form-control" id="plan_month" required> 
                                            <label for="plan_month"> Plan Month </label>
                                            <div class="invalid-feedback">
                                              Please select a month!
                                           </div>
                                        </div>
                                        
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-danger" id="delete" type="button">
                                                <i class="fa fa-trash bigger-110"></i> Delete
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
                                {{ $csrf_token }}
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
                                        <div class="form-group has-float-label select-search-group has-required">
                                            <select name="shift" id="shift" class="form-control" required="required">
                                                <option value="" selected="selected">Select a Shift</option>
                                                <option value="1">Day</option>
                                                <option value="2">Night</option>
                                            </select>
                                            <label for="shift"> Shift </label>
                                            <div class="invalid-feedback">
                                              Please select a Shift!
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

    $(document).on('click','.line-plan-delete', function(){
        $('#plan-delete-form').modal('show');
    });
    $('#deleteProcess').submit(function (e) {
        e.preventDefault();
        $("#alert-section").hide();
        let formData = new FormData(this);
        $(".app-loader").show();

        $.ajax({
            type:'POST',
            url: url+"/production-tracking/line-loading-plan-delete",
            data: formData,
            contentType: false,
            processData: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: (response) => {
                $(".app-loader").hide();
                if(response.type === 'success'){
                    $.notify(response.message, 'success');
                    //location.reload();

                    $('#plan-delete-form').modal('hide');
                    document.getElementById('fileProcess').reset();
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
                    $.notify(response.message, 'success');
                    //location.reload();

                    $('#file-details').modal('hide');
                    document.getElementById('fileProcess').reset();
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

    $('#planDataForm').submit(function(e) {
        e.preventDefault();

        // Get form values
        let month = $('input[name="month"]').val();
        let unit = $('select[name="unit"]').val(); // Assuming it's a select box

        // Validation check
        if (!month || !unit) {
            alert('Please select both Month and Unit before submitting.');
            return; // Stop submission if validation fails
        }


        let formData = $(this).serialize();  // Convert form to query string
        // console.log(formData);
        $(".app-loader").show();

        // Construct the final URL with parameters
        let finalUrl = url + '/production-tracking/line-loading-plan?' + formData;

        // Update the browser URL without reloading
        window.history.pushState(null, '', finalUrl);

        $.ajax({
            url: finalUrl,
            type: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'  // Marks as AJAX request
            },
            success: function(data) {
                $('#planDataTable').html(data);
                $(".app-loader").hide();
            },
            error: function() {
                alert('Failed to load data.');
                $(".app-loader").hide();
            }
        });
        
    });

    $(document).on('click', '.pagination a', function (e) {
        e.preventDefault();
        let url = $(this).attr('href');
        loadPlanData(url);
    });

    // Function to load paginated data
    function loadPlanData(url) {
        $(".app-loader").show();
        $.ajax({
            url: url,
            type: 'GET',
            success: function (data) {
                $('#planDataTable').html(data);
                $(".app-loader").hide();
            },
            error: function () {
                alert('Failed to load data.');
                $(".app-loader").hide();
            }
        });
    }

</script>
@endpush
@endsection
