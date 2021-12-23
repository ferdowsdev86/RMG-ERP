@extends('hr.layout')
@section('title', 'Recruitment Process')
@push('css')
<style type="text/css">
     <style type="text/css">
        input[type=date]{
            position: relative;
        }
        input[type="date"]::-webkit-inner-spin-button,
        input[type="date"]::-webkit-calendar-picker-indicator {
            position: absolute;
            right:0;
            -webkit-appearance: none;
        }
        .table td {
            padding: 3px 5px;
        }
        table.table-head th{
            top: -1px;
            z-index: 10;
            vertical-align: middle !important;
        }
        .table th {
            padding: .5rem;
            vertical-align: middle !important;
        }
    .btn-primary.disabled, .btn-primary:disabled {
        color: #fff;
        background-color: #595f65;
        border-color: #53595f;
        background: #6c757d;
    }
  .iq-accordion-block{: ;
    padding: 10px 0;
  }
  .eligible-data .disburse-button{
    display: none;

  }
  .notifyjs-wrapper {
    z-index: 10000!important;
  }
</style>
@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Human Resource </a>
                </li> 
                <li>
                    <a href="#"> Recruitment </a>
                </li>
                <li class="active">Approval Process</li>
                <li class="top-nav-btn">
                    <a href="{{url('hr/')}}" class="btn btn-sm btn-primary pull-right"><i class="fa fa-list"></i> Recruitment List</a>
                </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        
        <div class="row">
            <div class="col">
              <form role="form" method="get" action="#" id="formData">
                @csrf
                <div class="iq-card" id="result-section">
                  <div class="iq-card-header d-flex pb-3">
                     <div class="iq-header-title w-100">
                        <div class="row">
                          <div style="width: 55%; float: left; margin-left: 15px; margin-top: 2px;">
                            <div id="result-section-btn">
                                @if(count($unit_data) > 0 )
                                    Submitted Recruitment for approval 
                                    @foreach($unit_data as $key => $v)
                                        <span style="cursor: pointer;" class="text-primary" onclick="getApprovalData({{$key}})">{{$unit[$key]['hr_unit_short_name']}}({{$v}})</span>, 
                                    @endforeach
                                @endif
                            </div>
                          </div>
                          
                          <div style="width: 40%; float: left">
                            <div class="row">
                              <div class="col-3 p-0">
                                  
                              </div>
                              <div class="col-4 pr-0">
                                
                              </div>
                              <div class="col-5 pl-0">
                                <div class="text-right">
                                    <button type="button" class="btn btn-sm btn-primary hidden-print print-hidden eligible-print" onclick="printDiv('print-section')" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report" style="display:none"><i class="las la-print"></i> </button>
                                  <a class="btn view no-padding clear-filter" data-toggle="tooltip" data-placement="top" title="" data-original-title="Clear Filter">
                                    <i class="las la-redo-alt" style="color: #f64b4b; border-color:#be7979"></i>
                                  </a>
                                  
                                  <a class="btn view no-padding filter" data-toggle="tooltip" data-placement="top" title="" data-original-title="Advanced Filter">
                                    <i class="fa fa-filter"></i>
                                  </a>
                                  
                                </div>
                              </div>
                            </div>
                            
                          </div>
                        </div>
                     </div>
                  </div>
                  
                </div>
              </form>
            </div>
        </div>
        <div class="iq-card">
            <div class="iq-card-body">
                <div class="approval-result" id="result-data">
                  <form id="recruitment-action" action="{{url('hr/recruitment/recruit-bulk-process-approval')}}" method="post"> 
                    @csrf 
                    <div class="row">
                        <div class="col-sm-3">
                            
                            <div style="padding-left: 15px;">
                                
                                
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <p class="text-center">
                                <strong style="font-size: 18px;">
                                    MBM Group
                                </strong></p>
                            <br>
                            <div class="row justify-content-center hidden-print" id="color-code">
                                <div class="offset-2 col-8">
                                    <ul class="color-bar m-0 p-0">
                                        
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-2">

                        </div>

                        <div class="col-sm-1 pl-0">
                            
                        </div>
                    </div>
                     
                    <br>
                    <div id="print-section">
                        <div id="incr-print" style="height: calc(60vh - 30px); overflow-y: auto;">
                                   
                            <table id="increment-table" class="table table-head table-hover" style="width:98%;border:1px solid #ccc;font-size:9px;position: relative;" cellpadding="2" cellspacing="0" border="1" align="center">
                                <thead>
                                    <tr>
                                        <th >SL</th>
                                        <th >Name</th>
                                        <th >Previous Organization</th>
                                        <th >Education</th>
                                        <th >Unit</th>
                                        <th >Designation</th>
                                        <th >Department</th>
                                        <th >Section</th>
                                        <th >DOJ</th>
                                        <th >Initial Proposed</th>
                                    @foreach($layer as $l)
                                        @php
                                            $approvalLength = explode(',',$l->approval_emp_type);
                                            
                                        @endphp
                                        <th>{{ $l->label_name }} @if(count($approvalLength) > 2)Approve @else Review @endif</th>
                                    @endforeach
                                        <th><input type="checkbox" class="checkBoxGroup" onclick="checkAllGroupRecurit(this)" id="check-all"  checked /></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $i = 0; $checkerConut = 0; @endphp
                                    @foreach($getRecruit as $recruit)
                                    <tr>
                                        <td>{{ ++$i }}</td>
                                        <td><a onClick="selectedGroup(this.id)" id="{{ $recruit->worker_id }}" class="select-group">{{ $recruit->worker_name }}</a></td>
                                        <td>{{ $recruit->last_org }}</td>
                                        <td>{{ $levelList[$recruit->education_level_id]??'' }} - <br> {{ $recruit->education_institute_name }}</td>
                                        <td>{{ $unit[$recruit->worker_unit_id]['hr_unit_short_name']??'' }}</td>
                                        <td>{{ $designation[$recruit->worker_designation_id]['hr_designation_name']??'' }}</td>
                                        <td>{{ $department[$recruit->worker_department_id]['hr_department_name']??'' }}</td>
                                        <td>{{ $section[$recruit->worker_section_id]['hr_section_name']??'' }}</td>
                                        <td>{{ date('Y-m-d', strtotime($recruit->worker_doj)) }}</td>
                                        <td>{{ $recruit->worker_salary }}</td>
                                        @php $access = 0; @endphp
                                        @foreach($layer as $l)
                                        <td>
                                            @php $showFlag = 0; @endphp
                                            @foreach($recruit->process as $p)
                                                @if($l->id == $p->process_id)
                                                    @if($p->status == 0 && auth()->user()->canany([$p->permission]))
                                                        @if($access != 1)
                                                            @php
                                                            $access = 1;
                                                            ++$checkerConut;
                                                            @endphp
                                                        @endif
                                                        <input type="hidden" name="recruit[{{ $recruit->worker_id }}][approval]" value="{{ $p->permission }}">

                                                        <input type="hidden" name="recruit[{{ $recruit->worker_id }}][id]" value="{{ $recruit->worker_id }}">
                                                        <input type="hidden" name="recruit[{{ $recruit->worker_id }}][emp_type]" value="{{ $recruit->worker_emp_type_id }}">
                                                        
                                                        <input type="hidden" name="recruit[{{ $recruit->worker_id }}][app_emp_type]" value="{{ $l->approval_emp_type }}">

                                                        <input id="inc_{{$recruit->worker_id}}" type="text" name="recruit[{{ $recruit->worker_id }}][amount]" class="form-control text-center recruit-amount" id="" value="{{ $p->salary }}" style="width:120px;margin:auto;height:25px;font-size: 11px;" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" data-checked="1">
                                                        
                                                    @else
                                                        {{ $p->salary }}
                                                    @endif

                                                    @php
                                                        $showFlag = 1;
                                                        break;
                                                    @endphp   
                                                @endif

                                            @endforeach
                                            @if($showFlag == 0)
                                            <p class="text-center">-</p>
                                            @endif
                                        </td>
                                            
                                        @endforeach
                                        <td>
                                            @if($access == 1)
                                            <input type='checkbox' class="checkbox-inc" style="margin: 0 auto;" onclick="checkSingle('{{$recruit->worker_id}}')" name="recruit[{{ $recruit->worker_id }}][status]" id="check_{{$recruit->worker_id}}" checked />
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                    
                                </tbody>
                                @if($i > 0)
                                <tfoot>
                                    
                                    <tr>
                                        <td colspan="10" style="text-align: right;position: sticky;background: #ececec;bottom: -1px; z-index: 100;"><b>Total</b></td>
                                        <td colspan="{{ count($layer) }}" style="text-align: center;position: sticky;background: #ececec;bottom: -1px; z-index: 100;">
                                            <b class="total-amount">0</b>
                                        </td>
                                        <td class="text-center" colspan="5" style="position: sticky;background: #ececec;bottom: -1px; z-index: 100;">
                                            
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="13" class="text-right" style="">
                                            @if($checkerConut > 0)
                                                <button type="submit" class="btn btn-sm btn-success"><i class="fa fa-save"></i> Approve</button>
                                            @endif
                                        </td>
                                    </tr>
                                </tfoot>
                            @else
                                <tr><td colspan="13" class="text-center">No Recruitment found!</td></tr>
                            @endif
                            </table>
                        </div> 
                    </div>
                </form>
                </div>
            </div>
        </div>
    </div>
</div>
@section('right-nav')
    @php
        $filter_status = '';
    @endphp
    
@endsection
  {{--  --}}
@include('common.right-navbar')
@include('hr.common.right-modal')
@push('js')
<script src="{{ asset('assets/js/moment.min.js')}}"></script>
<script type="text/javascript"> 

    $.fn.getForm2obj = function() {
      var _ = {};
      $.map(this.serializeArray(), function(n) {
        const keys = n.name.match(/[a-zA-Z0-9_]+|(?=\[\])/g);
        if (keys.length > 1) {
          let tmp = _;
          pop = keys.pop();
          for (let i = 0; i < keys.length, j = keys[i]; i++) {
            tmp[j] = (!tmp[j] ? (pop == '') ? [] : {} : tmp[j]), tmp = tmp[j];
          }
          if (pop == '') tmp = (!Array.isArray(tmp) ? [] : tmp), tmp.push(n.value);
          else tmp[pop] = n.value;
        } else _[keys.pop()] = n.value;
      });
      return _;
    }
    
    $(document).on('submit','#recruitment-action', function(e) {
        e.preventDefault();
        var count = 0;
        $('.recruit-amount').each(function( index ) {
            if($(this).data('checked') == 1){
                if(isNaN($(this).val()) || $(this).val() == 0 || $(this).val() == ''){
                    count++;
                }

            }
        });
        if(count > 1 ){
            if(confirm(count + ' selected employee(s) missing salary amount data. Do you want to ignore and continue?')){
                takeAction();
            }
        }else{
            takeAction();
        }
    });

    function takeAction()
    {
        $('.app-loader').show();
        var data = $('#recruitment-action').getForm2obj(),
            url = $("#recruitment-action").attr("action");

        const chunksize = 300;

        const recruitment = Object.keys(data.recruit).reduce((c, k, i) => {
          if (i % chunksize == 0) {
            c.push(Object.fromEntries([[k, data.recruit[k]]]));
          } else {
            c[c.length - 1][k] = data.recruit[k];
          }
          return c;
        }, []);

        // apply promise for one after one request
        var promises = [];
        for (i = 0; i < recruitment.length; i++) {

            var request = $.ajax({
                type: "POST",
                url: url,
                data : {
                    _token : data._token,
                    recruitment : recruitment[i],
                    approval_process: @json($layer)
                },
                success: function(res)
                {
                    // console.log(res);
                    $.notify(res.msg,res.status);
                    if(res.status === 'success'){
                        window.location.reload();
                    }
                    
                },
                error: function (reject) {
                }
            });

            promises.push(request);

        }

        $.when.apply(null, promises).done(function() {
            
            $('.app-loader').hide();
        });
    }
    $(document).on("change",'#report_type', function(){
        var type = $(this).val();
        $("#increment_type").val(type).change();
        advFilter();
    });
    $(document).ready(function(){
        

        $('#checkAll').click(function(){
            var checked =$(this).prop('checked');
            var selectemp = 0;
            if(!checked) {
                selectemp = $('#AssociateTable tr.add input:checkbox:checked').length;
                selectemp = totalempcount - selectemp;
                totalempcount = 0;
            } else {
                selectemp = $('#AssociateTable tr.add input:checkbox:not(:checked)').length;
            }
            $('#AssociateTable tr.add input:checkbox').prop('checked', checked);
            totalempcount = totalempcount+selectemp;
            $('#selectEmp').text(totalempcount);
        });
    });


    $(document).on('keypress','#AssociateSearch',function(e){
        if (e.keyCode === 13 || e.which === 13) {
            e.preventDefault();
            return false;
        }
    });

    $("body").on("keyup", "#AssociateSearch", function(e) {
        var v = $(this).val();
        if(v){
            if(e.keyCode == 13){
                $("#increment-table tbody tr").addClass("hide");
                $("tr[class*='"+v+"']").removeClass("hide"); 
                $("#check-all").addClass("hide"); 
            }
        }else{
            $("#increment-table tbody tr").removeClass("hide");
            $("#check-all").removeClass("hide"); 
        }
        
    });

    $(".cancel_details").click(function() {
        $(".overlay-modal-details, .show_item_details_modal").fadeOut("slow", function() {
          /*Remove inline styles*/

          $(".overlay-modal, .item_details_dialog").removeAttr("style");
          $('body').css('overflow', 'unset');
        });
    });

    $('#checkAll').click(function(){
        var checked =$(this).prop('checked');
        var selectemp = 0;
        if(!checked) {
            selectemp = $('input:checkbox:checked').length;
            
        } else {
            selectemp = $('input:checkbox:not(:checked)').length;
        }
        $('input:checkbox').prop('checked', checked);
    });

    $('body').on('click', 'input:checkbox', function() {
        if(!this.checked) {
            $('#checkAll').prop('checked', false);
        }
        else {
            var numChecked = $('input:checkbox:checked:not(#checkAll)').length;
            var numTotal = $('input:checkbox:not(#checkAll)').length;
            if(numTotal == numChecked) {
                $('#checkAll').prop('checked', true);
            }
        }
        
    });

    function checkSingle(as_id)
    {
        if($('#check_'+as_id).is(':checked')){
            $('#inc_'+as_id).data('checked',1);
        }else{
            $('#inc_'+as_id).data('checked',0);
        }
        getSum();
    }

    function getSum()
    {
        var total = 0; 
        var emp = 0; 
        $('.recruit-amount').each(function( index ) {
            if($(this).val() && $(this).data('checked') == 1){
                total += parseInt($(this).val()); 
                emp++; 
            }
        });
        
        var totalS = parseFloat(total);
        $('.total-top-amount').text(totalS);
        $('.total-amount').text(total);
        $('.total-employee').text(emp);
    }

    $(document).on('keyup','.recruit-amount',function(){
        
        getSum();
    });

    function checkAllGroupRecurit(val){
        var id = '';
      if($(val).is(':checked')){
        $('.checkbox-inc').prop("checked", true);
        $('.recruit-amount').data('checked',1);
       
      }else{
        $('.checkbox-inc').prop("checked", false);
        $('.recruit-amount').data('checked',0);
      }
      getSum();
    }

    $(document).ready(function() {
        getSum();

        $('#activityReport').on('submit', function(e) {
              e.preventDefault();
              activityProcess();
        });
        //getApprovalData();
        $("input[type=number]").addClass('inputnumber');
        $("input[type=number]").on("focus", function() {
            $(this).on("keydown", function(event) {
                if (event.keyCode === 38 || event.keyCode === 40 || event.keyCode === 69) {
                event.preventDefault();
            }
        });
        $(this).on("mousewheel", function(event) {
            event.preventDefault();
        });
      });
    });

    
    
</script>
@endpush

@endsection
