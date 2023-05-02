@extends('hr.layout')
@section('title', 'Salary Init')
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
                    <a href="#">Operation</a>
                </li>
                <li class="active">Salary Init</li>
                <li class="top-nav-btn">
                    <a class="btn btn-primary btn-sm pull-right" href="{{ url('hr/operation/support-process') }}"><i class="las la-sync-alt"></i> Process Activity</a>
                </li>
            </ul><!-- /.breadcrumb -->
        </div>

        <div class="panel panel-info">
          <div class="panel-body">
            <div class="panel panel-success">
                <div class="panel-heading"><h6>Salary Process</h6></div>
                <div class="panel-body" style="background: #fbfbfb;">
                    <div class="msg" id="top-msg">
                        <div class="alert alert-warning ">
                            <span class="alert-icon"><i class="fa fa-refresh fa-spin"></i></span>
                            <div class="notification-info">
                                <h5 class=""><b id="unitName"></b> : Salary is being processed! Please don't close this page</h5>

                            </div>
                        </div>
                    </div>
                    <div class="att_status_section row" id="progressbar-box">
                        <div class="col-sm-1">
                            <img class="img-responsive" src="{{ asset('assets/img/loader-box.gif')}}" style="max-width: 64px;" alt="Synchronizing..." />
                        </div>
                        <div class="col-sm-11">
                            <h5><i class="fa fa-dot-circle-o"></i> <b id="show-log-data"></b></h5>
                            <div class="process_section" >
                                <div class="progress">
                                    <div class="progress-bar progress-bar-info progress-bar-striped active" id="progress-bar" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width:0%">
                                      0%
                                    </div>
                                </div>
                                <!--  -->
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="accordion" class="accordion-style panel-group">
                <div class="panel panel-info">
                    <div class="panel-heading file-processing-log">
                        <h2 class="panel-title">
                            <a class="accordion-toggle collapsed" data-toggle="collapse" data-parent="#accordion" href="#individual" aria-expanded="false">
                                <i class="bigger-110 ace-icon fa fa-angle-right" data-icon-hide="ace-icon fa fa-angle-down" data-icon-show="ace-icon fa fa-angle-right"></i>
                                &nbsp;Log
                            </a>
                            <a class="btn btn-info btn-xx pull-right" onClick="printDiv('log-section')">
                                <i class="bigger-110 ace-icon fa fa-print"></i> Print
                            </a>
                        </h2>
                    </div>

                    <div class="panel-collapse collapse" id="individual" aria-expanded="false" style="height: 0px;">
                        <div class="panel-body">
                            <div id="log-section"></div>
                        </div>
                    </div>
                </div>
            </div>
          </div>
        </div>
    </div>
</div>

@push('js')
<script>
    var url = "{{ url('/') }}";
    var _token = $('input[name="_token"]').val();
    var request = @json($request);
    $("#unitName").html(request.unit_name);
    $("#show-log-data").html(request.stage_name);
    var cur = 0;
    let datas = @json($chunk_values);
    var per = (100 / datas.length);
    var i = 0;
    var flag = 0;
    initial(datas);
    function initial(datasa) {
        if (typeof datasa[i] !== "undefined") {
            if (typeof datas[i+1] === "undefined") {
                flag = 1;
            }
        	processingData(datasa[i], i, datasa);
        }
    }

    function processingData(val, indKey, datas) 
    {
        $.ajax({
            url: url+'/hr/operation/salary-re-init-process-execute',
            type: "post",
            data: {
              _token : _token,
              request : request,
              getdata: val,
              flag: flag
            },
            success: function(response){
                // console.log(response);
                if(response.status == 'success'){
                    indKey = parseInt(indKey+1);
                    cur = parseFloat(parseFloat(cur) + parseFloat(per)).toFixed(2);
                    if(cur<100){
                        $('#progress-bar').html(cur+'%');
                        $('#progress-bar').css({width: cur+'%'});
                        $('#progress-bar').attr('aria-valuenow', cur+'%');
                    }
                    // console.log(datas, indKey)
                    if (typeof datas[indKey] === "undefined") {
                    	if(request.stage !== '4'){
                    		setTimeout(function () {
	                    		cur = 0;
							    datas = (response.chunk_values);
							    request = response.request;
							    per = (100 / datas.length);
							    i = 0;
							    flag = 0;
                                if (typeof datas[i+1] === "undefined") {
                                    flag = 1;
                                }
                                $("#show-log-data").html(request.stage_name);
	                        	initial(datas);
	                        }, 3000);
                    	}else{
                    		setTimeout(function () {
                                $("#progressbar-box").hide();
                                $("#top-msg").html('<div class="alert alert-success "><span class="alert-icon"><i class="fa fa-check"></i></span><div class="notification-info"><h5 class="">'+request.unit_name+' : '+request.month_year+' Salary has been processed, please wait 10 minutes for preparation.</h5><a href="'+url+'/hr/operation/salary-re-initialization" class="btn btn-warning btn-xs"> <i class="fa fa-reply-all"></i> Back</a></div></div>');
                            }, 4000);
                    	}
                    }else{
                        val = datas[indKey];
                        if (typeof datas[indKey+1] === "undefined") {
				    		flag = 1;
				    	}else{
				    		flag = 0;
				    	}
                        processingData(val, indKey, datas);
                    }
                
                } else{
                    $("#log-section").prepend("<h6>"+response.message+"</h6>");
                    $("#top-msg").html('<div class="alert alert-success "><span class="alert-icon"><i class="fa fa-check"></i></span><div class="notification-info"><h5 class="">'+request.unit_name+' : '+request.month_year+' There was a problem with the salary process, please try again.</h5><a onClick="'+processingData(val, indKey, datas)+'" class="btn btn-warning btn-xs"> <i class="fa fa-reply-all"></i> Redo</a></div></div>');
                }
            },
            error: function(response) {
                $("#log-section").prepend("<h6>"+response+"</h6>");
            }
        });
    }
    

</script>
@endpush
@endsection
