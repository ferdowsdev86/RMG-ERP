@extends('user.layout')
@section('title', 'Leave Application')
@section('main-content')
@push('css')
    <style>
        .leave-balance-table{width: 100% !important;}
        #attcal .iq-card-header{
            display: none !important;
        }
        #brand-head{ display:none; }
        #attcal .panel .panel-body{
            padding: 0;
        }
        #result-data-section {
            height: 470px;
            overflow: auto;
        }
        #employee-info-jobcard{
            display: none;
        }
    </style>
@endpush
<div class="main-content">
	<div class="main-content-inner">
		<div class="breadcrumbs ace-save-state" id="breadcrumbs">
			<ul class="breadcrumb">
				<li>
					<a href="#"> ESS </a>
				</li>
				<li class="active"> Leave Application</li>
                <li class="top-nav-btn">
                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Online Leave Manual Guideline"  class="leave-manual btn btn-sm btn-success text-white"><i class="las la-laptop-code"></i> Guideline</a>
                    &nbsp;
                    <a class="btn btn-sm btn-primary pull-right" id="leave-list" rel='tooltip' data-tooltip-location='left' data-tooltip='Leave List'>
                            <i class="fa fa-list"> List </i>
                        </a>
                </li>
			</ul><!-- /.breadcrumb -->
		</div>

		<div class="page-content">
            @include('inc/message')
            <div class="panel panel-success">
              {{-- <div class="panel-heading"><h6>Leave Application</h6></div>  --}}
                <div class="panel-body">
                    <div class="row">
                        <div class="col-sm-5" style="border-right: 1px solid #d1d1d1;">
                            Leave Balance - {{ date("Y") }}
                            @include('hr.timeattendance.leave.leave-balance-table')
                            <hr>
                            <div style="">
                                {{ Form::open(['url'=>'hr/ess/leave_application', 'class'=>'form-horizontal pad', 'files' => true]) }}
                                <!-- PAGE CONTENT BEGINS -->
                                <input type="hidden" name="leave_ass_id" value="{{ auth()->user()->associate_id }}">
                                <input type="hidden" name="leave_status" value="0">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group has-required has-float-label select-search-group">

                                            <select name="leave_type" id="leave_type" class="col-xs-12 no-select"  data-validation="required" data-validation-error-msg="Leave type is required" >
                                                <option value="">Select Leave Type</option>
                                                <option value="Casual">Casual</option>
                                                <option value="Earned">Earned</option>
                                                <option value="Sick">Sick</option>
                                                <option value="Maternity">Maternity</option>
                                            </select>
                                            <label  for="leave_type">Leave Type</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group has-float-label">
                                            <label for="leave_comment"> Note </label>
                                            <textarea name="leave_comment" id="leave_comment" class="form-control" placeholder="Description" rows="1"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-12 mb-3">
                                        <i class="fa fa-list text-primary "></i>
                                        Find leave eligible date
                                    </div>
                                    <div class="col-6">

                                        <div class="form-group has-required has-float-label mb-0">
                                            <input type="date" name="leave_from" id="leave_from" class="form-control" required />
                                            <label  for="leave_from">From Date </label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div id="multipleDateAccept" class="form-group has-required has-float-label mb-0">

                                            <input type="date"  name="leave_to" id="leave_to" class="form-control" required />
                                            <label  for="leave_from">To Date </label>
                                        </div>

                                    </div>
                                    <div class="col-sm-12">
                                        <p id="select_day" class="text-success"></p>
                                        <p id="error_leave_text" class="text-danger"></p>
                                    </div>
                                </div>
                                <div id="leave-date" class="p3">

                                </div>
                                <div class="form-group  file-zone mb-0">
                                    <label  for="file"> Supporting File </label>
                                    <input type="file" name="leave_supporting_file" class="file-type-validation" data-file-allow='["docx","doc","pdf","jpeg","png","jpg"]' autocomplete="off" />
                                    <div class="invalid-feedback" role="alert">
                                        <strong>Select a file</strong>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <span id="file_upload_error" class="text-danger" style="; font-size: 12px;">Only <strong>docx, doc, pdf, jpeg, jpg or png</strong> file supported(<1 MB).</span>

                                </div>
                                @if($employee->reporting_to == null)
                                <div class="form-group has-float-label has-required has-float-label select-search-group">
                                    {{ Form::select('send_to', [], null, ['placeholder'=>'Select Associate\'s ID', 'id'=>'send_to', 'class'=> 'associates form-control', 'required'=>'required']) }}
                                    <label for="send_to"> Send for approval </label>
                                </div>
                                @else
                                <div class="form-group">
                                    <span id="file_upload_error" class="text-success" style="; font-size: 12px;"><strong>Your Reporting @if($employee->reporting_type == 'Male') Sir @else Madam @endif: </strong> </span>
                                    <input type="hidden" name="send_to" value="{{$employee->reporting_to}}">
                                </div>
                                @endif
                                <div id="basic-info"></div>
                                <div class="form-group">
                                    <button class="btn btn-primary pull-right" type="submit" id="leave_entry" disabled="disabled">
                                        <i class="fa fa-check bigger-110"></i> Submit
                                    </button>

                                </div>
                                {{ Form::close() }}
                                </div>
                            </div>
                            <!-- /.col -->
                        <div class="col-sm-7 pl-0 pr-0">
                            {{-- <div id="leaveHistory"></div> --}}
                            <div class="row">
                                <div class="col-sm-3"></div>
                                <div class="col-sm-3">
                                    <div class="form-group has-required has-float-label">
                                        <input type="month" name="jobcard-month" id="jobcard-month" class="form-control" value="{{ date('Y-m') }}" max="{{ date('Y-m') }}" />
                                        <label for="jobcard-month">Month</label>
                                    </div>
                                </div>

                                <div class="col-sm-3">
                                    <button class="btn btn-primary" id="jobcard-generate"> <i class="fa fa-search"></i> Generate</button>
                                </div>
                                <div class="col-sm-3"></div>
                            </div>
                            <div class="">
                                <div id="attcal" class="widget-main no-padding">
                                <br>
                                <br>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
		</div><!-- /.page-content -->
	</div>
</div>
<div class="modal right fade" id="right_modal_item_leave" tabindex="-1" role="dialog" aria-labelledby="right_modal_item_leave">
    <div class="modal-dialog modal-lg right-modal-width" role="document" >
      <div class="modal-content">
        <div class="modal-header">
          <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
            <i class="las la-chevron-left"></i>
          </a>
          <h5 class="modal-title right-modal-title text-center" id="modal-title-right-leave"> &nbsp;Online Leave Manual Guideline </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="modal-content-result" id="content-result">
              <iframe src="{{ asset('assets/files/manual/online-leave.pdf')}}" width="100%" height="100%" style="height: calc(98vh);"></iframe>
          </div>

        </div>

      </div>
    </div>
  </div>
@include('hr.common.right-modal')
@push('js')
<script type="text/javascript">
$(document).ready(function()
{
    var urlD = '{{ url("/") }}';
    var dojCount = '{{ $dojCount }}';
    const sel_type = $("#leave_type"),
          sel_from = $('#leave_from'),
          sel_to   = $('#leave_to'),
          sel_day  = $('#select_day'),
          sel_associate = '{{ auth()->user()->associate_id }}',
          sendUser = '{{ $employee->reporting_to }}';
    jobCard();
    if(sendUser !== ''){
        sendForUser(sendUser);
    }
    $("#leave_type").on("change", function(e){
        $.ajax({
            url: '{{ url("hr/ess/leave_check") }}',
            type: 'post',
            dataType: 'json',
            data: {
                "_token": "{{ csrf_token() }}",
                associate_id: sel_associate,
                leave_type: $(this).val()
            },
            success: function(data)
            {
                if(data.stat == 'false'){
                    var leave = $("#leave_type").val();
                    $("#leave_type").val('');
                    toastr.options.progressBar = true ;
                    toastr.options.positionClass = 'toast-top-center';
                    toastr.error(data.msg);
                }


            },
            error: function(xhr)
            {
                alert('failed...');
            }
        });
        $('#leave_to').val('');
        $('#leave_from').val('');
        $('#select_day').html('');
        $('#leave_entry').attr("disabled",true);
    });

    //Dates entry alerts......................................
   /* $('#leave_from').on('dp.change',function(){
        $('#leave_to').val( $('#leave_from').val());
    });*/

    $(document).on('change','#leave_from,#leave_to', function(){
        var formval = $('#leave_from').val();
        var lv_to_date = $('#leave_to').val();
        var l_type = $('#leave_type').val();
        if(sel_associate && l_type){
            //validate date format
            if((/[12]\d{3}-(0[1-9]|1[0-2])-(0[1-9]|[12]\d|3[01])/).test(formval) && (/[12]\d{3}-(0[1-9]|1[0-2])-(0[1-9]|[12]\d|3[01])/).test(lv_to_date) && formval && lv_to_date){

                const from_date = new Date(formval);
                const to_date   = new Date(lv_to_date);
                if(from_date > to_date){
                    $(this).val(formval);
                    toastr.options.progressBar = true ;
                    toastr.options.positionClass = 'toast-top-center';
                    toastr.error('From date is later than To date');

                    /*$('#select_day').html('You have selected  <span style="color: #ff0909;font-weight:600;">1</span> day.');*/
                }
                    const from = new Date($('#leave_from').val());
                    const to   = new Date($('#leave_to').val());

                    const diffTime = Math.abs(to.getTime() - from.getTime());
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                    if(isNaN(diffDays)){
                        $('#select_day').html('');
                    }else{

                        $('#select_day').html('You have selected  <span style="color: #ff0909;font-weight:600;">'+(diffDays+1)+'</span> day(s).');

                        $.ajax({
                            url: '{{ url("hr/ess/leave_length_check") }}',
                            type: 'post',
                            dataType: 'json',
                            data: {
                                "_token": "{{ csrf_token() }}",
                                associate_id: sel_associate,
                                leave_type: l_type,
                                sel_days: diffDays+1,
                                from_date: $('#leave_from').val(),
                                to_date: $('#leave_to').val(),
                                usertype : 'ess'
                            },
                            success: function(data)
                            {
                                console.log(data);
                                if(data.stat == 'false'){
                                    $('#select_day').html('<span style="color:#da0000;">'+data.msg+'</div>');
                                    $('#leave_entry').attr("disabled",true);
                                    toastr.options.progressBar = true ;
                                    toastr.options.positionClass = 'toast-top-center';
                                    toastr.error(data.msg);
                                }else{
                                    $('#leave_entry').attr("disabled",false);
                                }
                            },
                            error: function(xhr)
                            {
                                alert('failed...');
                            }
                        });
                    }

            }else{
                $('#select_day').html('');
            }

        }else{
            $('#select_day').html('');
            $('#leave_to').val('');
            $('#leave_from').val('');

            toastr.options.progressBar = true ;
            toastr.options.positionClass = 'toast-top-center';
            toastr.error('Please select leave type!');
        }
    });
    //Dates entry alerts end..............................................

    //File upload validation....
    $('#leave_supporting_file').on('change', function(){
        var fileExtension = ['docx','doc','pdf','jpeg','png','jpg'];
        if ($.inArray($(this).val().split('.').pop().toLowerCase(), fileExtension) == -1) {
            $('#file_upload_error').show();
            $(this).val('');
        }
        else{
            $('#file_upload_error').hide();
        }
    });


    // new

    $.notify.defaults({globalPosition: 'bottom right'})
    var balance = @json($balance);


    function resetForm()
    {
        sel_from.val(''),sel_to.val(''),
        sel_day.html(''),$('#leave-date').html('')
        $('#error_leave_text').html(''),
        $('#leave_entry').attr("disabled",true);
    }

    sel_type.on("change", function(e){
        var type = sel_type.val().toLowerCase();
        if(type){
            if(type != 'special'){
                bl = balance[type].total - balance[type].enjoyed;
                if(bl < 1){
                    $(this).notify('This employee has no available '+type+' leave','error');
                    resetForm()
                    sel_type.val('').trigger('change')
                }
            }
        }

    });



    $(document).on('change','#leave_from',function(){
        var leave_from = sel_from.val();
        sel_to.val(leave_from).attr('min',leave_from);
    });

    function calculateDays(from, to){
        from = new Date(from),
        to   = new Date(to);
        let diffTime = Math.abs(to.getTime() - from.getTime()),
            diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

        return (diffDays + 1);
    }

    function checkLength(associate_id, leave_from, leave_to, type, days)
    {

        $.ajax({
            url: '{{ url("hr/timeattendance/split-leave-days") }}',
            type: 'post',
            data: {
                "_token": "{{ csrf_token() }}",
                associate_id: associate_id,
                from_date: leave_from,
                to_date: leave_to,
                type: type,
                days: days
            },
            success: function(res)
            {
                $('#leave-date').html(res);
            },
            error: function(xhr)
            {
            }
        });
    }

    function checkBalance(type, days)
    {
        if(type != 'special'){
            if(type === 'earned' && dojCount < 365){
                return 'Get eligible earn leave for service length of more than 1 year';
            }
            bl = balance[type].total - balance[type].enjoyed;
            if(bl < days){
                return 'This employee has available '+bl+' days of '+type+' leave!';
            }
        }
        return 'success';

    }

    $(document).on('click', '#day-group', function(){
        var checked = $(this).is(":checked");
        $('.leave-date-item:not(:disabled)').prop('checked',checked)
        $('#selLeaveDays').html($('.leave-date-item:checked').length)

    })

    $(document).on('change','#leave_from,#leave_to', function(){
        var leave_from = sel_from.val(),
            leave_to = sel_to.val(),
            associate_id = sel_associate,
            type = sel_type.val().toLowerCase();

        if(associate_id && type && leave_from){
            var days = calculateDays(leave_from,leave_to);
            if(isNaN(days)){
                sel_day.html('');
                $('#error_leave_text').html('');
            }else{
                var fm = 'You have selected  <span style="color: #ff0909;font-weight:600;">'+days+'</span> day(s).';
                sel_day.html(fm);
                var msg = checkBalance(type, days)
                //var msg = checkLength(associate_id, leave_from, leave_to, type, days);
                if(msg == 'success'){
                    $('#leave-date').html(loaderContent)
                    // go to the next step
                    checkLength(associate_id, leave_from, leave_to, type, days)
                    sel_day.html('')
                    $('#leave_entry').attr("disabled",false);
                }else{
                    sel_day.html(fm+'<br><span class="text-danger">'+msg+'</span>')
                    $('#leave_entry').attr("disabled",true);
                    $('#leave-date').html('')
                }
            }
        }else{
            sel_associate.notify('Please select Associate ID and Leave type')
            $('#leave_from').val(''),$('#leave_to').val(''),$('#leave-date').html('')
        }
    });

    $("#send_to").on("change", function(e){

        var associateid = $("#send_to").val();
        sendForUser(associateid);
    });

});

function sendForUser(associateid) {
    $("#basic-info").html(loaderContent);
    if(associateid){
        $.ajax({
            url: '{{ url("employee-basic-info") }}',
            type: 'get',
            data: {
                associate: associateid
            },
            success: function(res)
            {
                if(res !== 'error'){
                    $("#basic-info").html(res);
                }
            },
            error: function(xhr)
            {}
        });
    }
}

function leaveList() {
    var associate_id = '{{ auth()->user()->associate_id }}';
    $('#content-result-common').html(loaderContent);
    $.ajax({
        url: '{{ url("hr/ess/leave_history") }}',
        //dataType: 'json',
        data: {associate_id: associate_id},
        success: function(res)
        {
            setTimeout(function(){
                $("#content-result-common").html(res);
            }, 500);
        },
        error: function(xhr)
        {
            console.log(xhr);
        }
    });
}
$('#jobcard-generate').on('click', function(){
    jobCard();
});

function jobCard() {
    $('#attcal').html(loaderContent);
    $.ajax({
        url: "{{ url('hr/reports/job-card-report') }}",
        data: {
            associate: '{{ auth()->user()->associate_id }}',
            month_year: $('#jobcard-month').val()
        },
        type: "GET",
        success: function(response){
            if(response !== 'error'){
              setTimeout(function(){
                $("#attcal").html(response);
              }, 500);
            }else{
              console.log(response);
            }
        }
    });
}
$(document).on("click", "#leave-list", function(e) {
    showLeaveListModal();
});

$(document).ready(function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('list') === 'true') {
        showLeaveListModal();
    }
});

function showLeaveListModal() {
    $("#modal-title-common").html(' Leave History ');
    $('#right_modal_common').modal('show');
    $("#content-result-common").html(loaderContent);
    leaveList();
}
$(document).on('click', '.leave-manual', function() {
    $('#right_modal_item_leave').modal('show');
    $('#modal-title-right-leave').html();
});
</script>

@endpush
@endsection
