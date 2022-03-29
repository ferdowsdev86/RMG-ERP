@extends('hr.layout')
@section('title', 'Buyer Templates')
@section('main-content')
@push('css')
    <style type="text/css">
        .disabled-row::before {
            content: '';
            position: absolute;
            z-index: 10;
            width: 100%;
            height: calc(100% + 20px);
            height: -webkit-calc(100% + 20px);
            height: -moz-calc(100% + 20px);
            background: #099faf;
            opacity: 0.3;
            border-radius: 10px;
            top: -10px;
        }
        .custom-form-control{
            height: 25px;
            line-height: 25px;
            background: 0 0;
            border: 1px solid #d7dbda;
            font-size: 12px;
            border-radius: 10px;
            width: 100%;
            margin: 1px 0;
            text-align: center;
            min-width: 120px;
        }
        .fa-trash{
            font-size: 14px;
            position: relative;
            top: 3px;
            cursor: pointer;
            color: red;
        }
        .date-rows{
            display:  flex;
            justify-content: space-between;
        }
        .date-p{
            padding: 2px 10px;
            border: 1px solid #d1d1d1;
            border-radius: 10px;
            margin: 2px 0;
        }
        #sync-area{
            border-left: 1px solid  #099faf;
            }
        .btn-rounded {
            width: 100%;
            height: 25px;
            font-size: 12px;
            line-height: 13px;
            border-radius: 10px;
        }
        .buttons-area{
            padding: 3px 10px;
            justify-content: space-between;
            display: flex;
        }
        .bg-danger{
            border-color: #e3342f !important;
            background-color: #e3342f !important;
            background: #e3342f !important;
        }
        .nav-year {
            font-size: 13px;
            font-weight: bold;
            color: #9c9c9c;
            padding: 1px 10px;
            border-radius: 10px;
            margin: 0 2px;
            background: #eff7f8;
            display: inline-block;
        }
        .round-btn{
            border-radius: 25px;
            padding: 3px 20px;
        }
        .custom-height-field{
            height: 25px;
            line-height: 25px;
            background: 0 0;
            border: 1px solid #d7dbda;
            font-size: 12px;
            border-radius: 10px;
            width: 100%;
            margin: 1px 0;
            text-align: center;
        }
        .w-85{
            width: 85% !important;
        }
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
                    <a href="#">Buyer Mode</a>
                </li>
                <li class="top-nav-btn btn btn-sm btn-primary" data-toggle="modal" data-target="#right_modal_template"></li>
            </ul>
        </div>
    </div>
    <div class="panel">
        <div class="panel-body text-center p-2">
            @foreach(array_reverse($months) as $k => $i)
                <a href="{{url('hr/buyer/sync/'.$buyer->id.'?month='.$k)}}" class="nav-year @if($k== $reqMonth->copy()->format('Y-m')) bg-primary text-white @endif" data-toggle="tooltip" data-placement="top" title="" data-original-title="Sync buyer data of {{$i}}" >
                    {{$i}}
                </a>
            @endforeach
        </div>
    </div>

    <div class="page-content">
        <div class="panel panel-success" style=""> 
            <div class="panel-heading">
                <h6>Buyer Mode: {{$buyer->template_name}}</h6>
            </div>
            <div class="panel-body">
                
                <div class="row">
                    <div class="col-sm-4 ">
                        <div class="patient-steps">
                            <p class="text-primary font-weight-bold">{{$unit[$buyer->hr_unit_id] }}</p>
                           <div class="d-flex align-items-center justify-content-between">
                              <div class="col-md-6 pl-0">
                                 <div class="data-block">
                                    <p class="mb-0 text-primary">Template</p>
                                    <h5>{{$buyer->template_name}}</h5> 
                                    <p class="mb-0 text-primary">Month</p>
                                    <h5>{{$reqMonth->copy()->format('F, Y')}}</h5>
                                 </div>
                              </div>
                              <div class="col-md-6">
                                 <div class="progress-round patient-progress mx-auto" data-value="80">
                                    
                                    <div class="progress-value w-100 h-100 rounded-circle d-flex align-items-center justify-content-center text-center">
                                       <div class="h4 mb-0"><span class="text-primary font-weight-bold" style="font-size: 24px;">{{numberToTimeClockFormat($buyer->base_ot)}}</span><br> <span class="font-size-14">Hour</span></div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           
                        </div>
                        <form id="holiday-buyer" method="post">
                            <ul class="patient-role list-inline d-flex align-items-center p-0 mt-4 mb-0">
                              <li class="text-left m-0 w-100">
                                 {{-- <h6 class="text-primary">Set OT Hour</h6> --}}
                                 <b class="red"> * Set dynamic OT hour based on this month - {{$reqMonth->copy()->format('F, Y')}}</b>
                              </li>
                            </ul>
                            <hr>
                            <div class="form-inline mb-3 mt-10">
                                <div class="custom-control custom-radio custom-control-inline">
                                   <input type="radio" id="form-range" name="hour_type" class="date_type custom-control-input" value="0" @if($flag==0) checked @endif onclick="hourType('daily')">
                                   <label class="custom-control-label cursor-pointer" for="form-range"> Daily OT Hour </label>
                                </div>
                                
                                <div class="custom-control custom-radio custom-control-inline">
                                   <input type="radio" id="form-month" name="hour_type" class="date_type custom-control-input" value="1" @if($flag==1) checked @endif onclick="hourType('date-range')">
                                   <label class="custom-control-label cursor-pointer" for="form-month"> Date Range OT Hour </label>
                                </div>
                              </div>
                              <div id="date-range-form" style="@if($flag==0)display: none;@endif">
                                    <div id="date-append">
                                        @if(count($date_ot) > 0)
                                        @foreach($date_ot as $key=>$v)
                                        <div class="row">
                                            <div class="col-sm-4 pr-0">
                                                <div class="form-group has-float-label has-required">
                                                    <input type="date" name="range_start_date[]" class="custom-form-control " placeholder="Y-m-d" required="required" min="{{$start_date}}" max="{{$end_date}}" value="{{ date('Y-m-d', strtotime($v['start_date']))}}">
                                                    <label for="end-date"> Start Date </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 pr-0">
                                                <div class="form-group has-float-label has-required">
                                                    <input type="date" name="range_end_date[]" class="custom-form-control " placeholder="Y-m-d" required="required" min="{{$start_date}}" max="{{$end_date}}" value="{{ date('Y-m-d', strtotime($v['end_date']))}}">
                                                    <label for="end-date"> End Date </label>
                                                </div>
                                                
                                            </div>
                                            <div class="col-sm-3 pr-0">
                                                <div class="form-group has-float-label has-required">
                                                    <input type="number" step="any" class="custom-height-field" id="range_ot_hour" name="range_ot_hour[]" placeholder="Enter OT hour" required="required" value="{{ $v['ot_hour'] }}" autocomplete="off" onclick="this.select()" />
                                                    <label  for="range_ot_hour"> OT Hour </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-1 buttons-area">
                                                {{-- <i class="fa fa-edit" area-hidden="true"></i>  --}}
                                                <i class="fa fa-trash" area-hidden="true"></i>
                                            </div>
                                        </div>
                                        @endforeach
                                        @else
                                        <div class="row">
                                            <div class="col-sm-4 pr-0">
                                                <div class="form-group has-float-label has-required">
                                                    <input type="date" name="range_start_date[]" class="custom-form-control " placeholder="Y-m-d" required="required" min="{{$start_date}}" max="{{$end_date}}" value="">
                                                    <label for="end-date"> Start Date </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 pr-0">
                                                <div class="form-group has-float-label has-required">
                                                    <input type="date" name="range_end_date[]" class="custom-form-control " placeholder="Y-m-d" required="required" min="{{$start_date}}" max="{{$end_date}}" value="">
                                                    <label for="end-date"> End Date </label>
                                                </div>
                                                
                                            </div>
                                            <div class="col-sm-3 pr-0">
                                                <div class="form-group has-float-label has-required">
                                                    <input type="number" step="any" class="custom-height-field" id="range_ot_hour" name="range_ot_hour[]" placeholder="Enter OT hour" required="required" value="{{ $otHour}}" autocomplete="off" onclick="this.select()" />
                                                    <label  for="range_ot_hour"> OT Hour </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-1 buttons-area">
                                                {{-- <i class="fa fa-edit" area-hidden="true"></i>  --}}
                                                <i class="fa fa-trash" area-hidden="true"></i>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="row pr-0 mt-2">
                                        <div class="col-sm-3 pr-0">
                                            <button type="button" id="add-date-btn" class="btn btn-outline-primary btn-sm "><i class="fa fa-plus"></i> Date  </button>
                                        </div>
                                    </div>
                              </div>
                              <div id="daily-ot-hour" style="@if($flag==1)display: none;@endif">
                                <div class="form-group has-float-label has-required">
                                    <input type="number" step="any" class="form-control" id="ot_hour" name="ot_hour" placeholder="Enter OT hour" required="required" value="{{ $otHour}}" autocomplete="off" />
                                    <label  for="ot_hour"> OT Hour </label>
                                </div>
                              </div>
                            <hr>
                            <ul class="patient-role list-inline d-flex align-items-center p-0 mt-2 mb-0">
                              <li class="text-left m-0" style="width:95%">
                                 <h5 class="text-primary">
                                    Holidays
                                    <button type="button" id="add-btn" class="btn btn-outline-primary btn-sm pull-right"><i class="fa fa-plus"></i> Holiday</button>
                                </h5>
                              </li>
                           </ul>
                            <hr>
                            @csrf
                            <input type="hidden" name="month" value="{{$reqMonth->copy()->format('m')}}">
                            <input type="hidden" name="year" value="{{$reqMonth->copy()->format('Y')}}">
                            <div class="holidays-block">
                                @foreach($holidays as $key => $hl)
                                <div class="row">
                                    <div class="col-sm-5 pr-0">
                                        <input type="date" name="holidays[]" class="custom-form-control holiday_change" placeholder="Y-m-d" required="required" min="{{$start_date}}" max="{{$end_date}}" value="@if($temp_info){{$hl->date}}@else{{$hl->hr_yhp_dates_of_holidays}}@endif">
                                    </div>
                                    <div class="col-sm-5 pr-0">
                                        <input type="checkbox" value="@if($temp_info){{$hl->date}}@else{{$hl->hr_yhp_dates_of_holidays}}@endif" name="ot[]" class="weekend-ot" @if($temp_info && $hl->type == 2) checked @endif style="position: relative; top: 3px;" data-toggle="tooltip" data-placement="top" title="" data-original-title="Assign full day OT" >

                                        <input type="text" name="title[]" class="custom-form-control w-85" placeholder="Holiday Name" required value="@if($temp_info) {{$hl->title}} @else{{$hl->hr_yhp_comments}}@endif">
                                    </div>
                                    <div class="col-sm-2 buttons-area">
                                        {{-- <i class="fa fa-edit" area-hidden="true"></i>  --}}
                                        <i class="fa fa-trash" area-hidden="true"></i>
                                    </div>
                                </div>
                                @endforeach
                                
                            </div>
                            
                            {{-- festival holiday --}}
                            <hr>
                            <ul class="patient-role list-inline d-flex align-items-center p-0 mt-2 mb-0">
                              <li class="text-left m-0" style="width:95%">
                                 <h5 class="text-primary">
                                    Festival Holidays
                                    <button type="button" id="add-fes-btn" class="btn btn-outline-primary btn-sm pull-right"><i class="fa fa-plus"></i> Festival Holiday</button>
                                </h5>
                              </li>
                           </ul>
                            <hr>
                            <div class="festival-holidays-block">
                                @foreach($festivalHoliday as $key => $fhl)
                                <div class="row">
                                    <div class="col-sm-5 pr-0">
                                        <input type="date" name="festival_holidays[]" class="custom-form-control festival_holiday_change" placeholder="Y-m-d" required="required" min="{{$start_date}}" max="{{$end_date}}" value="@if($temp_info){{$fhl->date}}@else{{$fhl->hr_yhp_dates_of_holidays}}@endif">
                                    </div>
                                    <div class="col-sm-5 pr-0">
                                        <input type="text" name="festival_title[]" class="custom-form-control w-85" placeholder="Holiday Name" required value="@if($temp_info) {{$fhl->title}} @else{{$fhl->hr_yhp_comments}}@endif">
                                    </div>
                                    <div class="col-sm-2 buttons-area">
                                        <i class="fa fa-trash" area-hidden="true"></i>
                                    </div>
                                </div>
                                @endforeach
                                
                            </div>
                            
                            @if($temp_info == null)
                                <div class="row">
                                    <div class="offset-sm-3 col-sm-6">
                                        <button type="button" id="start-sync" class="btn btn-success mt-3"><i class="fa fa-save"></i> Getting Started &nbsp;&nbsp;&nbsp;&nbsp; &#8594;</button>
                                    </div>
                                </div>
                            @else
                                <div class="row">
                                    <div class="offset-sm-3 col-sm-6">
                                        <button type="button" id="start-sync" class="btn btn-success mt-3 round-btn"><i class="fa fa-save"></i> Update</button>
                                    </div>
                                </div>
                                

                                {{-- <button type="button" id="start-sync-update" class="btn btn-danger mt-3 round-btn">Update & Sync &nbsp;</button> --}}
                            @endif
                            
                        </form>
                        
                    </div>
                    <div class="col-sm-8" style="position: relative;">
                        {{--  if get holidays --}}
                        
                        <div id="sync-area" class="row @if($temp_info == null) disabled-row @endif" >
                            <div class="col-sm-12">
                                <input type="checkbox" class="checkBoxGroup" onclick="checkAllGroup(this)" id="check-all" checked />
                                <button  class="btn btn-sm btn-primary sync" style="font-size: 11px;" onclick="syncAll()"  >Sync All <i class="fa fa-refresh" aria-hidden="true"></i></button>

                            </div>
                            @foreach($date_array as $key => $dates)
                                <div class="col-sm-6">
                                    <table style="width: 100%" border="0">
                                        <tr>
                                            <td>Date</td>
                                            <td>Synced</td>
                                            <td></td>
                                        </tr>
                                        @foreach($dates as $k => $d)
                                            <tr @if($d > date('Y-m-d')) disabled class="text-muted" @endif style="border-bottom: 1px solid #d1d1d1;">
                                                <td>
                                                    <input type='checkbox' class="checkbox-sync" style="position: relative;top: 3px;" value="{{$d}}" id="check_{{$d}}" @if($d > date('Y-m-d')) disabled @else checked @endif/> 

                                                    <i class="fa fa-calendar" aria-hidden="true"></i>
                                                    <span>{{$d}}</span> 
                                                </td>
                                                <td class="count-{{$d}}" style="text-align: right;padding-right: 20px;">
                                                    @if(isset($getSynced[$d]))
                                                    {{$getSynced[$d]->count}}
                                                    @else
                                                        0
                                                    @endif
                                                </td>
                                                <td style="text-align: center;padding: 3px 0;">

                                                    <button id="date-{{$d}}" class="btn btn-sm btn-primary sync" style="font-size: 11px;" onclick="sync('{{$d}}')" @if($d > date('Y-m-d')) disabled @endif >Sync <i class="fa fa-refresh" aria-hidden="true"></i></button>
                                                </td>
                                                
                                            </tr>
                                         
                                        @endforeach  
                                    </table>
                                 </div>
                            @endforeach
                        </div>
                        {{--  --}}
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>

@push('js')
<script type="text/javascript">
    var tempId = '{{ $tempId }}';
    var loaderContent = '<div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>';

    var newdate = '<div class="row"> <div class="col-sm-5 pr-0"> <input min="{{$start_date}}" max="{{$end_date}}" type="date" name="holidays[]" class="custom-form-control holiday_change" placeholder="Y-m-d" > </div><div class="col-sm-5 pr-0"><input type="checkbox" value="" name="ot[]" class="weekend-ot" style="position: relative; top: 3px;"data-toggle="tooltip" data-placement="top" title="" data-original-title="Assign full day OT" > <input type="text" name="title[]" class="custom-form-control w-85 " placeholder="Holiday Name"> </div><div class="col-sm-2 pr-0 buttons-area"> <i class="fa fa-trash" area-hidden="true"></i> </div></div>';
    var newfesdate = '<div class="row"> <div class="col-sm-5 pr-0"> <input min="{{$start_date}}" max="{{$end_date}}" type="date" name="festival_holidays[]" class="custom-form-control festival_holiday_change" placeholder="Y-m-d" > </div><div class="col-sm-5 pr-0"><input type="text" name="festival_title[]" class="custom-form-control w-85 " value="Festival Holiday"> </div><div class="col-sm-2 pr-0 buttons-area"> <i class="fa fa-trash" area-hidden="true"></i> </div></div>';
    
    var otdate = '<div class="row"><div class="col-sm-4 pr-0"><div class="form-group has-float-label has-required"><input type="date" name="range_start_date[]" class="custom-form-control " placeholder="Y-m-d" required="required" min="{{$start_date}}" max="{{$end_date}}" value=""><label for="end-date"> Start Date </label></div></div><div class="col-sm-4 pr-0"><div class="form-group has-float-label has-required"><input type="date" name="range_end_date[]" class="custom-form-control" placeholder="Y-m-d" required="required" min="{{$start_date}}" max="{{$end_date}}" value=""><label for="end-date"> End Date </label></div></div><div class="col-sm-3 pr-0"><div class="form-group has-float-label has-required"><input type="number" step="any" class="custom-height-field" id="range_ot_hour" name="range_ot_hour[]" placeholder="Enter OT hour" required="required" value="{{ $otHour}}" autocomplete="off" onclick="this.select()" /><label  for="range_ot_hour"> OT Hour </label></div></div><div class="col-sm-1 buttons-area"><i class="fa fa-trash" area-hidden="true"></i></div></div>';

    function checkAllGroup(val){
        if($(val).is(':checked')){
            $('.checkbox-sync').prop("checked", true);
        }else{
            $('.checkbox-sync').prop("checked", false);
        }
    }

    function syncAll()
    {
        // apply promise for one after one request
        var promises = [];
        $(".app-loader").show();
        $('.checkbox-sync').each(function() {
            if ($(this).is(":checked") && !$(this).is(":disabled")) {
                var date = $(this).val(),
                    request = $.ajax({
                        url: '{{ url('hr/buyer/sync/'.$buyer->id) }}',
                        type: "POST",
                        data : {
                            _token: "{{ csrf_token() }}", 
                            temp_id: tempId,
                            date: date,
                        },
                        beforeSend: function() {
                            $('#date-'+date).addClass("bg-danger").attr('disabled',true);
                            $('#date-'+date+' i').addClass('fa-spin');
                        },
                        success: function(res){
                            $('.count-'+date).text(res.count);
                            $('#date-'+date).removeClass("bg-danger").attr('disabled',false);
                            $('#date-'+date+' i').removeClass('fa-spin');
                            $.notify('Date: '+date+' Data sync successfully!','success');
                        },
                        error: function (reject) {
                        }
                    });
                promises.push(request);
            }
        });

        $.when.apply(null, promises).done(function() {
            // update salary process
            $.ajax({
                url: '{{ url('hr/buyer/salary-process/'.$buyer->id) }}',
                type: "POST",
                data : {
                    _token: "{{ csrf_token() }}", 
                    month: '{{$reqMonth->copy()->format('m')}}',
                    year: '{{$reqMonth->copy()->format('Y')}}'
                },
                beforeSend: function() {
                },
                success: function(res){
                    $(".app-loader").hide();
                    $.notify('Data synced successfully! Now salary is being processed');
                },
                error: function (reject) {
                }
            });
        });

    }

    $(document).on('click','#add-btn', function(e){
        $('.holidays-block').append(newdate);
    });

    $(document).on('click','#add-fes-btn', function(e){
        $('.festival-holidays-block').append(newfesdate);
    });

    $(document).on('click','#add-date-btn', function(e){

        $('#date-append').append(otdate);
    });

    $(document).on('click','.fa-trash', function(e){
        $(this).parent().parent().remove();
    });

    function syncHoliday(){
        $.ajax({
            url: '{{ url('hr/buyer/holidays/'.$buyer->id) }}',
            type: "POST",
            data : $('#holiday-buyer').serializeArray(),
            success: function(res){
                // console.log(res);
                if(res.status == 1){
                    tempId = res.temp_id;
                    $('#sync-area').removeClass('disabled-row');
                    $.notify(res.msg, 'success');
                }else{
                    $.notify(res.msg, 'error');
                }
            },
            error: function (reject) {
            }
        });
    }

    function syncSetup(){
        $.ajax({
            url: '{{ url('hr/buyer/monthly-advance-setup/'.$buyer->id) }}',
            type: "POST",
            data : $('#holiday-buyer').serializeArray(),
            success: function(res){
                console.log(res);
                if(res.status == 1){
                    tempId = res.temp_id;
                    $('#sync-area').removeClass('disabled-row');
                    $.notify(res.msg, 'success');
                    window.location.reload();
                }else{
                    $.notify(res.msg, 'error');
                }
            },
            error: function (reject) {
            }
        });
    }

    $('#start-sync').on('click', function(e){
        syncSetup();
    });

    $('#start-sync-update').on('click', function(e){
        syncSetup();
        syncAll();
    });

    function sync(date)
    {
        
        $.ajax({
            url: '{{ url('hr/buyer/sync/'.$buyer->id) }}',
            type: "POST",
            data : {
                _token: "{{ csrf_token() }}", 
                date: date,
                temp_id: tempId,
                process: 1
            },
            beforeSend: function() {
                $('#date-'+date).addClass("bg-danger").attr('disabled',true);
                $('#date-'+date+' i').addClass('fa-spin');
            },
            success: function(res){
                // console.log(res)
                $('.count-'+date).text(res.count);
                $('#date-'+date).removeClass("bg-danger").attr('disabled',false);
                $('#date-'+date+' i').removeClass('fa-spin');
                $.notify(date+'  synced successfully!','success');
            },
            error: function (reject) {
            }
        });
    }

    function hourType(value){
        if(value == 'daily'){
          $("#daily-ot-hour").show();
          $("#date-range-form").hide();
        }else if(value == 'date-range'){
          $("#daily-ot-hour").hide();
          $("#date-range-form").show();
        }
    }
    $(document).on('change', '.holiday_change', function(event) {
        var date = $(this).val();
        $(this).parent().parent().find('.weekend-ot').val(date);
    });
</script>
@endpush
@endsection