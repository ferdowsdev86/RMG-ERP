@extends('hr.layout')
@section('title', 'Earn Leave Sheet')

@section('main-content')
@push('css')
  <style>
    .single-employee-search {
      margin-top: 82px !important;
    }
    .view:hover{
      color: #ccc !important;
      
    }
    .grid_view{

    }
    .view i{
      font-size: 25px;
      border: 1px solid #000;
      border-radius: 3px;
      padding: 0px 3px;
    }
    .view.active i{
      background: linear-gradient(to right,#0db5c8 0,#089bab 100%);
      color: #fff;
      border-color: #089bab;
    }
    .iq-card .iq-card-header {
      margin-bottom: 10px;
      padding: 15px 15px;
      padding-bottom: 8px;
    }
    .bonus-excel{
        position: absolute; top: 16px; left: 72px;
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
                    <a href="#">Payroll</a>
                </li>
                <li class="active"> Earn Leave Sheet</li>
            </ul>
        </div>
        @php
          $reFor = 1;
          $reGro = 'as_department_id';

        @endphp
        <div class="page-content"> 
            <div class="row">
                <div class="col-12">
                    <form class="" role="form" id="activityReport" > 
                        <div class="panel">
                            <div class="panel-heading">
                                <h6>
                                  Earn Leave Sheet Process
                                  
                                </h6>
                            </div>
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-3">
                                        <div class="form-group has-float-label select-search-group">
                                            <input type="text" id="unit" value="{{ $unitList[$elProcess->unit_id]['hr_unit_name']??'' }}" readonly class="form-control">
                                            
                                          <label for="unit">Unit</label>
                                        </div>
                                        
                                        <div class="form-group has-float-label select-search-group">
                                            <select name="location[]" class="form-control capitalize select-search" id="location">
                                                <option selected="" value="">Choose Location...</option>
                                                @foreach($locationList as $key => $value)
                                                <option value="{{ $key }}">{{ $value }}</option>
                                                @endforeach
                                            </select>
                                          <label for="location">Location</label>
                                        </div>
                                        <div class="form-group has-float-label select-search-group">
                                            <select name="area" class="form-control capitalize select-search" id="area">
                                                <option selected="" value="">Choose Area...</option>
                                                @foreach($areaList as $key => $value)
                                                <option value="{{ $key }}">{{ $value }}</option>
                                                @endforeach
                                            </select>
                                            <label for="area">Area</label>
                                        </div>
                                        
                                    </div>
                                    <div class="col-3">
                                        <div class="form-group has-float-label select-search-group">
                                            <select name="department" class="form-control capitalize select-search" id="department" disabled>
                                                <option selected="" value="">Choose Department...</option>
                                            </select>
                                            <label for="department">Department</label>
                                        </div>
                                        <div class="form-group has-float-label select-search-group">
                                            <select name="section" class="form-control capitalize select-search " id="section" disabled>
                                                <option selected="" value="">Choose Section...</option>
                                            </select>
                                            <label for="section">Section</label>
                                        </div>
                                        <div class="form-group has-float-label select-search-group">
                                            <select name="subSection" class="form-control capitalize select-search" id="subSection" disabled>
                                                <option selected="" value="">Choose Sub Section...</option> 
                                            </select>
                                            <label for="subSection">Sub Section</label>
                                        </div>
                                        
                                    </div> 
                                    <div class="col-3">
                                        <div class="form-group has-float-label select-search-group">
                                            <select name="floor_id" class="form-control capitalize select-search" id="floor_id" disabled >
                                                <option selected="" value="">Choose Floor...</option>
                                            </select>
                                            <label for="floor_id">Floor</label>
                                        </div>
                                        <div class="form-group has-float-label select-search-group">
                                            <select name="line_id" class="form-control capitalize select-search" id="line_id" disabled >
                                                <option selected="" value="">Choose Line...</option>
                                            </select>
                                            <label for="line_id">Line</label>
                                        </div>
                                        <div class="form-group has-float-label select-search-group">
                                            <select name="otnonot" class="form-control capitalize select-search" id="otnonot" >
                                                <option selected="" value="">Choose...</option>
                                                <option value="0">Non-OT</option>
                                                <option value="1">OT</option>
                                            </select>
                                            <label for="otnonot">OT/Non-OT</label>
                                        </div>
                                        
                                        
                                        <input type="hidden" id="reportformat" name="report_format" value="{{ $reFor }}">
                                        <input type="hidden" id="reportGroup" name="report_group" value="{{ $reGro }}">
                                        
                                        <input type="hidden" name="el_id" value="{{ $elProcess->id}}">
                                        <input type="hidden" name="approval_id" value="{{ $proApproval->id}}">
                                        
                                    </div>
                                    <div class="col-3">
                                        
                                        <div class="form-group has-float-label has-required">
                                          <input type="text" class="report_date form-control" id="year" placeholder="Year" value="{{ $elProcess->year }}"autocomplete="off" readonly>
                                          <label for="year">Year</label>
                                        </div>
                                        <div class="form-group has-float-label has-required select-search-group">
                                            <?php
                                              $bonusStatus = [
                                                '1' => 'Active',
                                                '6' => 'Maternity'
                                              ];
                                            ?>
                                            {{ Form::select('emp_status[]', $bonusStatus, null, ['placeholder'=>'Select Status ', 'class'=>'form-control capitalize select-search', 'id'=>'estatus', 'required']) }}
                                            <label for="estatus">Status</label>
                                        </div>
                                        <div class="form-group has-float-label has-required select-search-group">
                                            <?php
                                              $payType = ['all'=>'All','cash' => 'Cash','dbbl'=>'DBBL','rocket'=>'Rocket'];
                                            ?>
                                            {{ Form::select('pay_status', $payType, 'all', ['placeholder'=>'Select Payment Type', 'class'=>'form-control capitalize select-search', 'id'=>'paymentType', 'required']) }}
                                            <label for="paymentType">Payment Type</label>
                                        </div>
                                        <div class="form-group">
                                          <button class="btn btn-primary nextBtn btn-lg pull-right" type="submit" ><i class="fa fa-search"></i> Filter</button>
                                        </div>

                                    </div>   
                                </div>
                                
                                <div class="row">
                                  <div id="exampleModalCenteredScrollable" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenteredScrollableTitle" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered" role="document">
                                       <div class="modal-content">
                                        <form class="form-horizontal" role="form" action="#" id="auditBonus">
                                          <div class="modal-header">
                                             <h5 class="modal-title" id="exampleModalCenteredScrollableTitle"><strong> </strong> Bonus for </h5>
                                             <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                             <span aria-hidden="true">×</span>
                                             </button>
                                          </div>
                                          <div class="modal-body">
                                            <h4>Bonus process  </h4>
                                              <p class="text-muted">-by {{ Auth::user()->name }}</p>
                                            <div class="custom-control custom-switch text-center mb-3">
                                              <input name="status" type="checkbox" class="custom-control-input" id="status" value="1" checked>
                                              <label class="custom-control-label" for="status">Confirm</label>
                                           </div>
                                           <div class="form-group has-float-label">
                                              <input type="text" class="form-control" id="comments" name="comment" placeholder="Type Audit Comments" value="" autocomplete="off" />
                                              <label for="comments">Comments</label>
                                           </div>
                                           @if($elProcess->unit_id == 1)
                                           <input type="hidden" name="unit[]" value="1">
                                           <input type="hidden" name="unit[]" value="4">
                                           <input type="hidden" name="unit[]" value="5">
                                           @else
                                            <input type="hidden" name="unit[]" value="{{ $elProcess->unit_id }}">
                                           @endif
                                           <input type="hidden" name="year" value="{{ $elProcess->year }}">
                                           
                                          </div>
                                          <div class="modal-footer">
                                             <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                             <button type="button" id="auditBonus" class="btn btn-primary auditbtn">Save</button>
                                          </div>
                                        </form>
                                       </div>
                                    </div>
                                 </div> 
                                </div>

                            </div>
                            
                        </div>
                        
                    </form>
                    <!-- PAGE CONTENT ENDS -->
                </div>
                <!-- /.col -->
            </div>
            <div class="row">
                <div class="col">
                  <div class="iq-card">
                    <div class="iq-card-header d-flex mb-0">
                       <div class="iq-header-title w-100">
                          <div class="row">
                            <div class="col-5">
                              <span id="result-section-btn" style="display: none; ">
                                <button class="btn btn-sm btn-primary hidden-print" onclick="printDiv('report_section')" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report"><i class="las la-print"></i> </button>
                                {{-- <button class="btn btn-sm btn-info hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download">
                                  <i class="fa fa-file-excel-o"></i>
                                </button> --}}
                              </span>
                              
                            </div>
                            <div class="col-2 text-center">
                              <h4 class="card-title capitalize inline">
                                
                              </h4>
                            </div>
                            <div class="col-5">
                              <div class="row">
                                <div class="col-4 pr-0">
                                  
                                </div>
                                <div class="col-5 pr-0">
                                  <div class="format">
                                    <div class="form-group has-float-label select-search-group mb-0">
                                        <?php
                                            $type = ['as_unit_id'=>'Unit','as_department_id'=>'Department','as_designation_id'=>'Designation', 'as_section_id'=>'Section'];
                                        ?>
                                        {{ Form::select('report_group_select', $type, $reGro, ['class'=>'form-control capitalize', 'id'=>'reportGroupHead']) }}
                                        <label for="reportGroupHead">Report Format</label>
                                    </div>
                                  </div>
                                </div>
                                <div class="col-3 pl-0">
                                  <div class="text-right">
                                    <a class="btn view grid_view no-padding" data-toggle="tooltip" data-placement="top" title="" data-original-title="Summary Report View" id="1">
                                      <i class="las la-th-large"></i>
                                    </a>
                                    <a class="btn view list_view no-padding" data-toggle="tooltip" data-placement="top" title="" data-original-title="Details Report View" id="0">
                                      <i class="las la-list-ul"></i>
                                    </a>
                                    
                                  </div>
                                </div>
                              </div>
                              
                              
                            </div>
                          </div>
                       </div>
                    </div>
                    <div class="iq-card-body no-padding">
                      <div class="result-data" id="result-data">
                        <div class="panel"><div class="panel-body"><p style="text-align:center;margin:100px;"><i class="ace-icon fa fa-spinner fa-spin orange bigger-30" style="font-size:60px;"></i></p></div></div>
                      </div>
                    </div>
                 </div>
                  
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>
@include('hr.common.right-modal')
@push('js')
<script src="{{ asset('assets/js/moment.min.js')}}"></script>
<script type="text/javascript">
   
  $(document).ready(function(){   
      elProcess();
      $('#activityReport').on('submit', function(e) {
        e.preventDefault();
        elProcess();
      });
      $(".grid_view, .list_view").click(function() {
      var value = $(this).attr('id');
      // console.log(value);
      $("#reportformat").val(value);
      $('input[name="employee"]').val('');
      elProcess();
    });
      
    $("#reportGroupHead").on("change", function(){
      var group = $(this).val();
      $("#reportGroup").val(group);
      elProcess();
    });
    function elProcess(){
        // console.log(loader)
        $("#result-data").html(loaderContent);
        $("#single-employee-search").hide();
        
        var form = $("#activityReport");
        var flag = 0;
        
        if(flag === 0){
          $("#result-section-btn").show();
          $('html, body').animate({
              scrollTop: $("#result-data").offset().top
          }, 2000);
          $.ajax({
              type: "GET",
              url: '{{ url("hr/payroll/earn-leave-report") }}',
              data: form.serialize(), // serializes the form's elements.
              headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
              },
              success: function(response)
              {
                // console.log(response);
                if(response !== 'error'){
                  $("#result-data").html(response);
                }else{
                  // console.log(response);
                  $("#result-data").html('');
                }
                if(format == 0 && response !== 'error'){
                  $("#single-employee-search").show();
                  $('.list_view').addClass('active').attr('disabled', true);
                  $('.grid_view').removeClass('active').attr('disabled', false);
                }else{
                  $("#single-employee-search").hide();
                  $('.grid_view').addClass('active').attr('disabled', true);
                  $('.list_view').removeClass('active').attr('disabled', false);
                }
              },
              error: function (reject) {
                  console.log(reject);
              }
          });
        }else{
          console.log('required');
          $("#result-data").html('');
        }
    }
      
    // change unit
    $('#unit').on("change", function(){
          $.ajax({
              url : "{{ url('hr/attendance/floor_by_unit') }}",
              type: 'get',
              data: {unit : $(this).val()},
              success: function(data)
              {
                  $('#floor_id').removeAttr('disabled');
                  
                  $("#floor_id").html(data);
              },
              error: function(reject)
              {
                 console.log(reject);
              }
          });

          //Load Line List By Unit ID
          $.ajax({
             url : "{{ url('hr/reports/line_by_unit') }}",
             type: 'get',
             data: {unit : $(this).val()},
             success: function(data)
             {
                  $('#line_id').removeAttr('disabled');
                  $("#line_id").html(data);
             },
             error: function(reject)
             {
               console.log(reject);
             }
          });
    });
    //Load Department List By Area ID
    $('#area').on("change", function(){
          $.ajax({
             url : "{{ url('hr/setup/getDepartmentListByAreaID') }}",
             type: 'get',
             data: {area_id : $(this).val()},
             success: function(data)
             {
                  $('#department').removeAttr('disabled');
                  
                  $("#department").html(data);
             },
             error: function(reject)
             {
               console.log(reject);
             }
          });
    });

    //Load Section List By department ID
    $('#department').on("change", function(){
        $.ajax({
            url : "{{ url('hr/setup/getSectionListByDepartmentID') }}",
            type: 'get',
            data: {area_id: $("#area").val(), department_id: $(this).val()},
            success: function(data)
            {
                $('#section').removeAttr('disabled');
                  
                $("#section").html(data);
            },
            error: function(reject)
            {
               console.log(reject);
            }
        });
    });
    //Load Sub Section List by Section
    $('#section').on("change", function(){
         $.ajax({
           url : "{{ url('hr/setup/getSubSectionListBySectionID') }}",
           type: 'get',
           data: {
             area_id: $("#area").val(),
             department_id: $("#department").val(),
             section_id: $(this).val()
           },
           success: function(data)
           {
              $('#subSection').removeAttr('disabled');
              
              $("#subSection").html(data);
           },
           error: function(reject)
           {
             console.log(reject);
           }
         });
    });

      // $('#reportFormat').on("change", function(){
      //   $('input[name="employee"]').val('');
      // });

    $('#auditBonus').on("click", function(){
        var status = 0;
        if ($("#status").is(":checked")) { 
            status = 1;
        }
        var sheetId = $('input[name="sheet_id"]').val();
        var comment = $('input[name="comment"]').val();
        var stage = $('input[name="stage"]').val();
        if(status == 0 && comment == ''){
            $.notify('If Audit Reject then Type Comment', 'error');
        }else{
            $('.auditbtn').attr('disabled','disabled');
            $.ajax({
                url : "{{ url('hr/operation/bonus-audit') }}",
                type: 'post',
                headers: {
                  'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                data: {
                    status: status,
                    id: sheetId,
                    comment: comment,
                    stage:stage
                },
                success: function(data)
                {
                    console.log(data);
                    $.notify(data.message, data.type);
                    if(data.type === 'success'){
                        window.location.href = data.url;
                    }
                },
                error: function(reject)
                {
                    $.notify(data.message, data.type);
                }
            });
        }
    });
     
  });
  
</script>
@endpush
@endsection