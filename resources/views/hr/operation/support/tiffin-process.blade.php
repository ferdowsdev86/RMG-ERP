@extends('hr.layout')
@section('title', 'Bill Process')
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
                <li class="active capitalize">Bill Process</li>
                <li class="top-nav-btn">
                    <a class="btn btn-outline-primary btn-sm pull-right" href="{{ url('hr/operation/support-process') }}"><i class="las la-sync-alt"></i> Process Activity</a>
                </li>
            </ul><!-- /.breadcrumb -->
        </div>

        <div class="pages">
            <bill-initial :attributes="{{ json_encode($data) }}" ></bill-initial>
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
