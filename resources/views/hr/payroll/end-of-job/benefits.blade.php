@extends('hr.layout')
@section('title', 'End of Job')
@section('main-content')
@push('css')
    <style type="text/css">
        input[readonly] {
            color: black !important;
            background: azure !important;
            cursor: default !important;
        }
        .custom-control-label:after, .custom-control-label:before {zoom:1.5;top: 2px;}
        .benefit-voucher .iq-card-body{
            padding: 0 !important;
        }
        .right-modal-width .modal-content .modal-header {
            position: fixed;
            width: 100%;
            top: 0;
            overflow: hidden;
            background: #fff;
            z-index: 1;
        }
        .right-modal-width .modal-content .modal-body {
            margin-top: 60px;
        }
        .right-modal-width .modal-content .modal-footer {
            position: fixed;
            width: 100%;
            bottom: 0;
            overflow: hidden;
            background: #fff;
        }
        #result-data-section{
            height: 400px;
            overflow: auto;
        }
    </style>
@endpush
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Human Resource </a>
                </li> 
                <li>
                    <a href="#"> Payroll </a>
                </li>
                <li class="active">End of Job </li>
                <li class="top-nav-btn"><a href="{{url('hr/payroll/given_benefits_list')}}" target="_blank" class="btn btn-sm btn-primary" ><i class="fa fa-list bigger-120"></i> Benefit List </a></li>
            </ul>
        </div>

        
        @include('inc/message')
        @if(auth()->user()->can('End of Job Benefits'))
        <div class="panel panel-success" style="">
            <div class="panel-body">
                {{Form::open(['url'=>'hr/payroll/benefits_save', 'class'=>'form-horizontal'])}}
                    <div class="row">
                        <div class="col-sm-2 pr-0">
                            <div class="form-group has-required has-float-label emp select-search-group">
                                
                                {{ Form::select('associate',  [Request::get('associate') => Request::get('associate')], Request::get('associate'), ['placeholder'=>'Select Associate\'s ID', 'id'=>'associate', 'class'=> 'allassociates form-control', 'data-validation'=>'required']) }}
                                <label >Employee</label>
                            </div>
                        </div>
                        <div class="col-sm-2 pr-0 operation">
                            <div class="form-group has-required has-float-label select-search-group operation">
                                <select id="benefit_on" name="benefit_on" class="form-control operation" required="required">
                                   <option value="">Select Type</option>
                                   <option value="on_left">Left</option>
                                   <option value="on_resign">Resign</option>
                                   <option value="on_dismiss">Dismiss</option>
                                   <option value="on_terminate">Termination</option>
                                   <option value="on_death">Death</option>
                                   <option value="on_retirement">Retirement</option>
                               </select>  
                                <label for="benefit_on">Benefit Type</label>
                            </div>
                        </div>
                        <div  id="death_reason_div" class="col-sm-2 pr-0" style="display: none;">
                            <div  class="form-group has-required has-float-label select-search-group operation" >
                                
                                <select id="death_reason"  name="death_reason" class="form-control death_reason "  required="required">
                                   <option value="none">Select One</option>
                                   <option value="natural_death" >Natural Death on Duty</option>
                                   <option value="duty_accidental_death">On Duty/On Duty Accidental Death </option>
                               </select>
                                <label >Death Reason</label>
                            </div>
                        </div>
                        
                        
                        <div id="suspension_days_div" class="col-sm-2  pr-0" style="display: none;">
                            <div class="form-group has-required has-float-label operation" >
                                
                                <input type="text" class="form-control " name="suspension_days" id="suspension_days" value="0" required="required">
                                <label >Suspension Days</label>
                            </div>
                        </div>
                        
                        <div class="col-sm-2 pr-0">
                            <div class="form-group has-float-label has-required operation" data-toggle="tooltip" data-placement="top" title="" data-original-title="Employee salary will be calculated based on this date! Date suggestion will be the last working day (If last leave date greater than attendance date then last leave date). If any holiday after last attendance date than that holiday will be last working day.">
                                
                                <input id="status_date" type="date" name="status_date" value="{{date('Y-m-d')}}" class="form-control operation" required  >
                                <label for="status_date operation">Effective Date</label>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group has-float-label has-required operation" data-toggle="tooltip" data-placement="top" title="" data-original-title="Employee salary will be calculated based on this date! Date suggestion will be the last working day (If last leave date greater than attendance date then last leave date). If any holiday after last attendance date than that holiday will be last working day.">
                                {{-- <input type="hidden" name="salary_date" id="salary_date"> --}}
                                <input id="salary_date" type="date" name="salary_date" value="{{date('Y-m-d')}}" class="form-control operation" required  >
                                <label for="salary_date operation">Salary Date</label>
                            </div>
                        </div>
                        <div id="notice_pay_div" class="col-sm-1 p-0 pt-2 pr-0" style="display: none;">
                            <div class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline operation">
                              <input type="checkbox" class="custom-control-input bg-primary pt-1" id="notice_pay" value="1">
                              <label class="custom-control-label" style="font-size: 13px; line-height: 14px;" for="notice_pay"> Notice Pay</label>
                            </div>
                        </div>
                        <div class="col-sm-2 pull-right">
                            <button type="button" class="btn btn-outline-primary operation" id="pay_button" disabled="disabled"><i class="fa fa-cog"></i> Proceed</button>
                        </div>
                    </div>
                    
                {{Form::close()}}
            </div>
        </div>
        @endif
        <div class="panel panel-success" style="">
            <div class="panel-body">

                <div class="row">
                    <div class="col-sm-4">
                        <div id="employee-profile-render" style="border-right: 1px solid #d1d1d1;"></div>
                        <div class="demo-profile">
                            
                            <div class="user-details-block" style="border-right: 1px solid #d1d1d1;padding-top: 1.5rem;">
                                <div class="user-profile text-center mt-0">
                                    <img id="avatar" class="avatar-130 img-fluid" src="{{ asset('assets/images/user/09.jpg') }} " onerror="this.onerror=null;this.src='{{ asset("assets/images/user/09.jpg") }}';">
                                </div>
                                <div class="text-center mt-3">
                                    <h4><b id="name">-------------</b></h4>
                                    <p><span id="designation">-------------</span>, <b id="department">----------</b></p>
                                </div>
                                <div class="text-center">
                                    <p class="mb-0"  id="unit">-----------------</p>
                                </div>
                                <div class="text-center">
                                    <p class="mb-0">DOJ: <b id="doj">-------------</b></p>
                                </div>
                            </div>
                            <br>
                            <ul class="speciality-list m-0 p-0">
                                <li class="d-flex mb-4 align-items-center">
                                   <div class="user-img img-fluid"><a href="#" class="iq-bg-warning"><i class="las f-18 la-dollar-sign"></i></a></div>
                                   <div class="media-support-info ml-3">
                                      <h6>Salary</h6>
                                      <p class="mb-0">Gross:  <span class="text-danger" id="gross_salary">0</span> Basic: <span class="text-success" id="basic_salary">0</span></p>
                                   </div>
                                </li>
                                <li class="d-flex mb-4 align-items-center">
                                   <div class="user-img img-fluid"><a href="#" class="iq-bg-info"><i class="las f-18 la-database"></i></a></div>
                                   <div class="media-support-info ml-3">
                                      <h6>Earned Leave</h6>
                                      <p class="mb-0">Total:  <span class="text-danger" id="total_earn_leave">0</span class="text-danger"> Enjoyed: <span class="text-warning" id="enjoyed_earn_leave">0</span > Remained: <span class="text-success" id="remained_earn_leave">0</span></p>
                                   </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-8 p-0">
                        <div id="benefit-voucher"></div>
                        <hr>
                        <div id="salary-voucher"></div>
                    </div>
                </div>
            </div>
        </div>
           
    </div>
</div>
{{-- modal --}}
<div class="modal right fade" id="right_modal_lg-group" tabindex="-1" role="dialog" aria-labelledby="right_modal_lg-group">
  <div class="modal-dialog modal-lg right-modal-width" role="document" > 
    <div class="modal-content">
      <div class="modal-header">
        <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
            <i class="las la-chevron-left"></i>
        </a>
        <h5 class="modal-title right-modal-title text-center" id="modal-title-right-group"> Review Process </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row">
            <div class="col-sm-3" style="border-right: 1px solid #d1d1d1;">
                <div id="preview-profile"></div>
            </div>
            <div class="col-sm-9">
                <div class="modal-content-result content-result" id="body_result_section"></div>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <div class="inner_buttons">
          <a class=" prev_btn btn btn-outline-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"><i class="las la-times"></i> Cancel </a>
          
          <button class=" btn btn-sm btn-outline-success confirm-modal" id="confirm-modal" type="button" tabindex="0">
           <i class="las la-check"></i> Confirm
          </button>
         
        </div>
      </div>
    </div>
  </div>
</div>
@push('js')
<script type="text/javascript">
    $(document).ready(function(){

        var associate = '{{request()->get('associate')}}';
        var left_date = '{{date("Y-m-d")}}';
        var effective_date = '{{date("Y-m-d")}}';
        if(associate){
            employe_info(associate);
        }

        $('#associate').on('change', function(){
            var emp_id = $(this).val();
            employe_info(emp_id);
        });

        function employe_info(emp_id) {
            if(emp_id != ""){
                $('.app-loader').show();
                $('#benefit-voucher').html('')
                $.ajax({
                    url : "{{ url('hr/payroll/benefits/get_employee_details') }}",
                    type: 'get',
                    dataType : 'json',
                    data: { 
                        emp_id : emp_id
                    },
                    success: function(data)
                    {
                        // console.log(data);
                        $('.demo-profile').hide();
                        $('#employee-profile-render').html(data.profile)
                        if(data.has_benefits == 1){

                            $('#benefit-voucher').html(data.benefits);
                            $('#salary-voucher').html(data.salary);
                            $('.operation').hide();

                        }else{
                            left_date  = data.attendance.left_date;
                            effective_date = data.attendance.effective_date;
                            $('#benefit-voucher').html(data.attendance.job_card);
                            $('#status_date').val(data.attendance.effective_date);
                            $('#salary_date').val(data.attendance.last_date);
                            // $('#salary_date').attr('max', data.attendance.effective_date);
                            $('#salary-voucher').html('');
                            $('.operation').show();
                        }
                        $('.app-loader').hide();
                    },
                    error: function(data)
                    {
                        $.notify('Something Wrong, Please try again', 'error');
                        effective_date = '';
                        $('#employee-profile-render').html('')
                        $('#benefit-voucher').html('');
                        $('#salary-voucher').html('');
                        $('.app-loader').hide();
                        $('.demo-profile').show();
                    }
                });
            }
            else{
                
                $('#benefit-voucher').html('');
                $('#salary-voucher').html('');
                $('.app-loader').hide();
            }

        }

        $('#benefit_on').on('change', function(){     
            var category = $(this).val();
            if(category == ''){
                $('#save_button').attr('disabled', 'disabled');
                $('#pay_button').prop('disabled', 'disabled');
            }
            else{
                $('#save_button').removeAttr('disabled');
                $('#pay_button').removeAttr('disabled');

                if(category == 'on_left'){
                    $('#status_date').val(left_date);
                    $.notify('Effective date has been changed for left employee')
                }else{
                    $('#status_date').val(effective_date);
                }

                if(category == 'on_death'){
                    $('#death_reason_div').show();
                }else{
                    $('#death_reason_div').hide();
                }

                if(category == 'on_resign' || category == 'on_terminate'){
                    $('#notice_pay_div').show();
                }else{
                    $('#notice_pay_div').hide();
                }

                if(category == 'on_dismiss'){
                    $('#suspension_days_div').show();
                }else{
                    $('#suspension_days_div').hide();
                }
            }
        });

        
    });

    $(document).on('click','#pay_button', function()
    {
        $("#body_result_section").html(loaderContent);
        $('#right_modal_lg-group').modal('show');
        var notice_pay = 0;
        if ($('input#notice_pay').is(':checked')) {
            notice_pay = 1;
        }
        $('#salary-voucher').html('');
        var renderProfile = $("#employee-profile-render").html();
        $("#preview-profile").html(renderProfile);
        $.ajax({
            url: '{{url("hr/payroll/preview_benefit_data")}}',
            type: 'get',
            dataType: 'json',
            data:{
                benefit_on      : $('#benefit_on').val(),
                associate_id    : $('#associate').val(),
                status_date     : $('#status_date').val(),
                salary_date     : $('#salary_date').val(),
                death_reason    : $('#death_reason').val(),
                suspension_days : $('#suspension_days').val(),
                notice_pay      : notice_pay
            },
            success: function(data){
                // console.log(data)
                $.notify(data.message, data.status);
                if(data.status === 'success'){
                    setTimeout(function(){
                        $("#body_result_section").html(data.benefit);
                    }, 1000);
                }else{
                    $("#body_result_section").html(data.status_msg);
                }
                
            },
            error: function(data){
                $.notify('Something Wrong, Please try again!','error');
            }
        });
    });

    $(document).on('change', '#status_date', function(event) {
        var date = $(this).val();
        var dateEx = date.split('-');
        if(dateEx[2] !== '01'){
            var myCurrentDate=new Date(date);
            var date=new Date(myCurrentDate);
                date.setDate(date.getDate() - 1);
            var year = date.getFullYear().toString(); 
            var month = (date.getMonth()+1).toString();                                   
            month = month < 10 ? '0' + month : month;       
            var day  = date.getDate().toString(); 
            day = day < 10 ? '0' + day : day;
            date = year+'-'+month+'-'+day;
        }
        $('#salary_date').val(date);
        // $('#salary_date').attr('max', $(this).val());
    });

    // $(document).on('click','#pay_button', function()
    // {
    //     $('.app-loader').show();
    //     var notice_pay = 0;
    //     if ($('input#notice_pay').is(':checked')) {
    //         notice_pay = 1;
    //     }

    //     $.ajax({
    //         {{-- url: '{{url('hr/payroll/save_benefit_data')}}', --}}
    //         type: 'get',
    //         dataType: 'json',
    //         data:{
    //             benefit_on      : $('#benefit_on').val(),
    //             associate_id    : $('#associate').val(),
    //             status_date     : $('#status_date').val(),
    //             salary_date     : $('#salary_date').val(),
    //             death_reason    : $('#death_reason').val(),
    //             suspension_days : $('#suspension_days').val(),
    //             notice_pay      : notice_pay
    //         },
    //         success: function(data){
    //             $.notify(data.message, data.status);
    //             $('#benefit-voucher').html(data.benefit);
    //             $('#salary-voucher').html(data.salary);
    //             $('.app-loader').hide();
    //         },
    //         error: function(data){
    //             $.notify('failed...','error');
    //             $('#benefit-voucher').html('');
    //             $('#salary-voucher').html('');
    //             $('.app-loader').hide();
    //         }
    //     });
    // });
    
    function banglaReason(reason){
        if(reason == 'on_resign'){
            return "ইস্তফা";
        }
        else if(reason == 'on_dismiss'){
            return "বরখাস্ত";
        }
        else if(reason == 'on_terminate'){
            return "অবসান";
        }
        else if(reason == 'on_death'){
            return "মৃত্যু";
        }

    }

    $(function(){
        $('body').on('click', '.printVoucher', function(){
            setTimeout(function(){
                // $('#printDiv')
                // var divToPrint = document.getElementById("print_div").innerHTML;
                var divToPrint = $(".print_div")[0].innerHTML;
                // console.log(divToPrint);
                var newWin=window.open('','Print-Window');
                newWin.document.open();
                newWin.document.write('<html><body onload="window.print()">'+divToPrint+'</body></html>');
                newWin.document.close();
                setTimeout(function(){newWin.close();},10);
            },500);
        });
    });
</script>
@endpush
@endsection