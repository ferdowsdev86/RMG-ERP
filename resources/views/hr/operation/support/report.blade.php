@extends('hr.layout')
@section('title', $type)
@section('main-content')
@push('css')
    <style>
        .alert-warning{
            background-color: #fdf0d4;
            border-color: #fdf0d4;
            color: #c88a0a;
            padding: 10px;
        }
        .alert-warning .alert-icon{
            background-color: #e19b0b;
        }

        .alert-success {
            background-color: #d6e9c6;
            border-color: #fdf0d4;
            color: #000;
            padding: 10px;
        }
        .alert-success .alert-icon {
            background-color: #9ddc9f;
        }
        .alert-icon {
            width: 40px;
            height: 40px;
            display: inline-block;
            border-radius: 100%;
        }
        .alert-icon i {
            width: 40px;
            height: 40px;
            display: block;
            text-align: center;
            line-height: 40px;
            font-size: 20px;
            color: #FFF;
        }
        .notification-info {
            margin-left: 10px;
        }
        /*.notification-info {
            margin-left: 56px;
            margin-top: -40px;
            min-height: 40px;
        }
        .notification-meta {
            margin-bottom: 3px;
            padding-left: 0px;
            list-style: none outside none;
        }*/
        .notification-sender {
            color: #414147;
        }
        .process_section{margin-top: 22px;}
        .file-processing-log .panel-title {margin-top: 3px; margin-bottom: 3px;}
        .file-processing-log .panel-title a:first-child{font-size: 15px;}
    </style>
@endpush
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Human Resource</a>
                </li>
                <li>
                    <a href="{{ url('hr/operation/support-process') }}">Operation</a>
                </li>
                <li class="active capitalize">{{ $type }}</li>
                <li class="top-nav-btn">
                    <a class="btn btn-outline-primary btn-sm pull-right" href="{{ url('hr/operation/support-process') }}"><i class="las la-sync-alt"></i> Process Activity</a>
                </li>
            </ul><!-- /.breadcrumb -->
        </div>

        <div class="panel panel-info">
          <div class="panel-body">
            <div class="data-indexing" id="data-indexing">
                <form id="form-action">
                    <div class="row">
                        @if(!in_array($type, ['maternity-active']))
                        <div class="@if($type == 'tiffin-dinner') col-2 @else col-3 @endif pr-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <select name="unit" class="form-control capitalize select-search" id="unit" required="">
                                    @foreach($units as $key => $value)
                                    <option value="{{ $key }}" @if(isset(request()->unit) && request()->unit == $key) selected @endif>{{ $value }}</option>
                                    @endforeach
                                </select>
                              <label for="unit">Unit</label>
                            </div>
                        </div>
                        @endif

                        <input type="hidden" name="type" id="type" value="{{ $type }}">
                        @if(in_array($type, ['salary', 'holiday-roster', 'shift-issue', 'lefty-process', 'rocket-account']))
                        @php
                            if(in_array($type, ['holiday-roster'])){
                                $month = date('Y-m');
                                $min = $month;
                            }else{
                                $month = date('Y-m', strtotime('-1 month'));
                                $min = $month;
                            }
                            
                        @endphp
                        <input type="hidden" value="0" id="report-status">
                        <div class="col-3 pr-0">
                            <div class="form-group has-float-label has-required">
                              <input type="month" class="report_date form-control" id="month" name="month_year" placeholder=" Month-Year"required="required" value="{{ $month }}" min="{{ $min }}" autocomplete="off" />
                              <label for="month">Month</label>
                            </div>
                        </div>
                        @else
                        <input type="hidden" value="1" id="report-status">
                        <div class="col-2 pr-0">
                            <div class="form-group has-float-label has-required">
                              <input type="date" class="report_date form-control" id="from_date" name="from_date" placeholder="YYYY-MM-DD" max="{{ date('Y-m-d') }}"  required="required" value="{{ date('Y-m-d') }}" autocomplete="off" />
                              <label for="from_date">From Date</label>
                            </div>
                        </div>
                        <div class="col-2 pr-0">
                            <div class="form-group has-float-label has-required">
                              <input type="date" class="report_date form-control" id="to_date" name="to_date" placeholder="YYYY-MM-DD"  max="{{ date('Y-m-d') }}" required="required" value="{{ date('Y-m-d') }}" autocomplete="off" />
                              <label for="to_date">To Date</label>
                            </div>
                        </div>
                        @endif
                        @if(in_array($type, ['rocket-account']))
                        <div class="col-3 pr-0">
                            <div class="form-group has-float-label has-required">
                                <input type="file" class="form-control" style="line-height: 16px;" id="file_upload" name="onExcelFile" />
                                <label for="file_upload" >File Upload</label>
                            </div>
                            <a href="{{ url('/assets/excel/hr/sampleAddAccount.xlsx') }}" download>
                                Sample Download
                            </a>
                        </div>
                        @endif
                        @if($type == 'tiffin-dinner')
                        <div class="col-2 pr-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <select name="bill_type" class="form-control capitalize select-search" id="bill_type" required="">
                                    @foreach($bill_type as $key => $value)
                                    <option value="{{ $key }}">{{ $value }}</option>
                                    @endforeach
                                </select>
                              <label for="bill_type">Bill Type</label>
                            </div>
                        </div>
                        <div class="col-2 pr-0 hide">
                            <div class="form-group has-float-label has-required select-search-group">
                                <select name="shift_time" class="form-control capitalize select-search" id="shift_time" required="">
                                    @foreach($bill_type as $key => $value)
                                    <option value="{{ $key }}">{{ $value }}</option>
                                    @endforeach
                                </select>
                              <label for="shift_time">Shift Time</label>
                            </div>
                        </div>
                        @endif
                        <div class="col-2">
                            <div class="form-group">
                              <button onclick="generate()" class="btn btn-primary nextBtn btn-lg pull-right" type="button" id="unitFromBtn"><i class="fa fa-search"></i> Process</button>
                            </div>
                        </div>  
                    </div>
                </form>
            </div>
            <div class="data-process-section" id="data-processing" style="display:none">
                <div class="panel panel-success">
                    <div class="panel-heading"><h6>Data Process</h6></div>
                    <div class="panel-body" style="background: #fbfbfb;">
                        <div class="msg" id="top-msg">
                            <div class="alert alert-warning ">
                                <span class="alert-icon"><i class="fa fa-refresh fa-spin"></i></span>
                                <div class="notification-info">
                                    <h5 class=""><b id="unitName"></b> Data is being processed! Please don't close this page</h5>

                                </div>
                            </div>
                        </div>
                        <div class="att_status_section row" id="progressbar-box">
                            <div class="col-sm-1">
                                <img class="img-responsive" src="{{ asset('assets/img/loader-box.gif')}}" style="max-width: 64px;" alt="Synchronizing..." />
                            </div>
                            <div class="col-sm-11">
                                <div class="process_section" >
                                    <div class="progress">
                                        <div class="progress-bar progress-bar-info progress-bar-striped active" id="progress-bar" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width:0%">
                                          0%
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{--  --}}
                    </div>
                </div>
                
            </div>

          </div>
        </div>
        <div class="panel panel-info">
            <div class="panel-heading file-processing-log ">
                <h2 class="panel-title">
                    <a>
                        <i class="bigger-110 ace-icon fa fa-angle-right" data-icon-hide="ace-icon fa fa-angle-down" data-icon-show="ace-icon fa fa-angle-right"></i>
                        &nbsp;Log
                    </a>
                    <a class="btn btn-info btn-sm pull-right" onClick="printDiv('log-section')">
                        <i class="bigger-110 ace-icon fa fa-print"></i>
                    </a>
                </h2>
            </div>

            <div class="panel-body" >
                <div class="panel-body">
                    <div id="log-section"></div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('js')
<script>

var incValue = 1;
    
function processbar(percentage) {
    var setFlug = $('#setFlug').val();
    if(parseInt(setFlug) === 1){
        var percentageVaule = 99;
        $('#progress-bar').html(percentageVaule+'%');
        $('#progress-bar').css({width: percentageVaule+'%'});
        $('#progress-bar').attr('aria-valuenow', percentageVaule+'%');
        
        setTimeout(() => {
            percentageVaule = 0;
            percentage = 0;
            $('#progress-bar').html(percentageVaule+'%');
            $('#progress-bar').css({width: percentageVaule+'%'});
            $('#progress-bar').attr('aria-valuenow', percentageVaule+'%');
            //$("#result-process-bar").css('display', 'none');
            $("#result-show").html(loaderContent);
        }, 300);
    }else if(parseInt(setFlug) === 2){
        console.log('error');
    }else{
        // set percentage in progress bar
        percentage = parseFloat(parseFloat(percentage) + parseFloat(incValue)).toFixed(2);
        $('#progress-bar').html(percentage+'%');
        $('#progress-bar').css({width: percentage+'%'});
        $('#progress-bar').attr('aria-valuenow', percentage+'%');
        if(percentage < 40 ){
            incValue = 1;
            // processbar(percentage);
        }else if(percentage < 60){
            incValue = 0.8;
        }else if(percentage < 75){
            incValue = 0.5;
        }else if(percentage < 85){
            incValue = 0.2;
        }else if(percentage < 98){
            incValue = 0.1;
        }else{
            return false;
        }
        setTimeout(() => {
            processbar(percentage);
        }, 1000);
    }

}

function generate() {

    processbar(0);
    $("#data-processing").show();
    $("#data-indexing").hide();
    var flag = 0;
    var reportStatus = $("#report-status").val();
    if(reportStatus === 1){
        // check to date from date
        var fromDate = $("#from_date").val();
        var toDate = $("#to_date").val();
        if(fromDate !== null && toDate !== null && Date.parse(fromDate) > Date.parse(toDate)){
            flag = 1;
            $.notify('From Date, To Date Something wrong', 'error');
        }
    }
    if(flag === 0){
        $.ajax({
            url: "{{ url('/hr/operation/support-process') }}",
            type: 'post',
            headers: {
              'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            data: $("#form-action").serialize(),
        })
        .done(function(response) {
            // console.log(response);
        })
        .fail(function(response) {
            $.notify('Something wrong, please try again!', 'error');
        })
        .always(function(response) {
            if(typeof response.type !== 'undefined'){
                $.notify(response.message, response.type);
                if(response.type === 'success'){
                    $("#log-section").html(response.value);
                    setTimeout(function(){
                        $("#data-processing").hide();
                        $("#data-indexing").show();
                    }, 1000)
                }
            }else{
                if(response !== 'error'){
                    $("#log-section").html(response);
                    setTimeout(function(){
                        $("#data-processing").hide();
                        $("#data-indexing").show();
                    }, 1000)
                }else{
                    $.notify("Something wrong, please reload page", 'error');
                }
            }
            
        });
        
    }
}

function dataProcess(argument) {
    console.log(argument);
    var datas = argument.valueChunk;
    var dataLength = datas.length - 1;
    var per = (100 / datas.length).toFixed(2);
    console.log(datas);
    console.log(dataLength);
    console.log(per);
    var i = 0;
    $.each(datas, function(len, val) {
        i++;
        setTimeout(function(){
            $.ajax({
                url: "{{ url('/hr/operation/support-data-process') }}",
                type: 'post',
                headers: {
                  'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                data: argument,
                success: function(response){
                    console.log(response);
                    // if(response == 'success'){
                    //     cur = parseFloat(parseFloat(cur) + parseFloat(per)).toFixed(2);
                    //     if(cur<100){
                    //         $('#progress-bar').html(cur+'%');
                    //         $('#progress-bar').css({width: cur+'%'});
                    //         $('#progress-bar').attr('aria-valuenow', cur+'%');
                    //     }
                    // }
                    // if(len === dataLength){
                    //     // console.log('complete');
                    //     $("#data-processing").hide();
                    //     $("#data-indexing").show();
                    // }
                    
                }, 
                error: function(response) {
                    console.log(response);
                }
            });
        }, 1000 * i);
    });
}
</script>
@endpush
@endsection
