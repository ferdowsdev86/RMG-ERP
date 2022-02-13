@extends('hr.layout')
@section('title', 'Approval Process')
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
    .iq-card-header, .color-bar{
        display: none !important;
    }
    .requesting-section p{
        font-size: 12px;
    }
    #html-2-pdfwrapper .table-head {
        height: 450px;
        overflow: auto;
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
                    <a href="{{ url('/hr') }}"> Human Resource </a>
                </li> 
                <li>
                    <a href="{{ url('hr/approval') }}"> Approval </a>
                </li>
                <li class="active">Leave Approval Process</li>
                <li class="top-nav-btn">
                    <div id="unit-summery" class="inline"></div>
                    <button type="button" class="btn btn-sm btn-primary hidden-print print-hidden eligible-print" onclick="printDiv('print-section')" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report" style="display:none"><i class="las la-print"></i> </button>
                    <a class="btn view no-padding clear-filter" data-toggle="tooltip" data-placement="top" title="" data-original-title="Clear Filter">
                        <i class="las la-redo-alt" style="color: #f64b4b; border-color:#be7979"></i>
                    </a>
                      
                    <a class="btn view no-padding filter" data-toggle="tooltip" data-placement="top" title="" data-original-title="Advanced Filter">
                        <i class="fa fa-filter"></i>
                    </a>

                    {{-- <a href="{{ url('hr/timeattendance/all_leaves') }}" class="btn btn-sm btn-primary pull-right" style="padding:4px;"><i class="fa fa-list"></i> List</a> --}}
                </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        
        <div class="row">
            <div class="col">
              <form role="form" method="get" action="{{ url("hr/timeattendance/leave-approval-list") }}" id="formReport">
                
                <div class="iq-card m-0" id="result-section"></div>
              </form>
            </div>
        </div>
        <div class="iq-card">
            <div class="iq-card-body p-0">
                <div class="approval-result" id="result-data">
                  
                </div>
            </div>
        </div>
    </div>
</div>
@section('right-nav')
    @php
        $filter_status = '';
    @endphp
    
    @if(isset($emp_status))
    <input type="hidden" name="emp_status[]" value="{{ $emp_status }}">
    @endif   
    
    <hr class="mt-2">
    <div class="form-group mb-2">
      <label for="" class="m-0 fwb">Employee Type <input type='checkbox' id="emptype" class="emptype-group group-checkbox bg-primary" checked onclick="checkAllGroup(this)" /></label>
      <hr class="mt-2">
      <div class="row">
        <div class="col pr-0">
            @foreach(emp_type_by_id() as $emptype)
            <div class="custom-control custom-checkbox custom-checkbox-color-check ">
              <input type="checkbox" name="emp_type[]" class="custom-control-input bg-primary emptype" value="{{ $emptype['emp_type_id'] }}" id="emptype-{{ $emptype['emp_type_id'] }}" checked>
              <label class="custom-control-label" for="emptype-{{ $emptype['emp_type_id'] }}"> {{ $emptype['hr_emp_type_name'] }}</label>
            </div>
            @endforeach
        </div>
      </div>
    </div>
@endsection
  {{--  --}}
@include('common.right-navbar')
@include('hr.common.right-modal')
@push('js')
<script src="{{ asset('assets/js/moment.min.js')}}"></script>
<script type="text/javascript"> 
    $(document).ready(function(){
        advFilter();
    });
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
    
    $(document).on('click','.process-submit', function(e) {
        e.preventDefault();
        var type = $(this).data('type');
        // $("#type").val(type);
        var comment = $("#comment").val();
        takeAction(type, comment, '#process-action');
    });

    $(document).on('click','.audit-pass, .audit-fail', function(e) {
        e.preventDefault();
        $('.app-loader').show();
        var type = $(this).data('type');
        var id = $(this).data('id');
        var url = $("#process-action").attr("action");
        $.ajax({
            type: "POST",
            url: url,
            data : {
                id: id,
                type: type
            },
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            success: function(res)
            {
                // console.log(res);
                $.notify(res.msg,res.type);
                if(res.type === 'success'){
                    window.location.reload();
                }
                $('.app-loader').hide();
                
            },
            error: function (reject) {
                console.log(reject)
            }
        });

    });
    // $(document).on('click','.audit-pass, .audit-fail', function(e) {
    //     e.preventDefault();
    //     var type = $(this).data('type');
    //     var ids = $(this).data('ids');
    //     var eaids = $(this).data('eaids');
    //     $("#check_"+eaids).attr('checked', true);
    //     var comment = '';
    //     if(type === 'reject'){
    //         comment = $("#cancle-"+ids).val();
    //     }
    //     var vcurStep = $('#row-'+ids+' input');
    //     takeAction(type, comment, vcurStep);
    // });

    // function takeAction(type, comment, dataId)
    // {
    //     $('.app-loader').show();
    //     var url = $("#process-action").attr("action");
    //     var data = $(dataId).getForm2obj();
    //     const chunksize = 300;

    //     const processdata = Object.keys(data.benefit).reduce((c, k, i) => {
    //       if (i % chunksize == 0) {
    //         c.push(Object.fromEntries([[k, data.benefit[k]]]));
    //       } else {
    //         c[c.length - 1][k] = data.benefit[k];
    //       }
    //       return c;
    //     }, []);
    //     // apply promise for one after one request
    //     var promises = [];
    //     for (i = 0; i < processdata.length; i++) {
    //         var request = $.ajax({
    //             type: "POST",
    //             url: url,
    //             data : {
    //                 // _token : data._token,
    //                 data : processdata[i],
    //                 approval_process: '',
    //                 type: type,
    //                 comment:comment
    //             },
    //             headers: {
    //                 'X-CSRF-TOKEN': '{{ csrf_token() }}',
    //             },
    //             success: function(res)
    //             {
    //                 // console.log(res);
    //                 $.notify(res.msg,res.status);
    //                 // if(res.status === 'success'){
    //                 //     window.location.reload();
    //                 // }
                    
    //             },
    //             error: function (reject) {
    //             }
    //         });

    //         promises.push(request);

    //     }

    //     $.when.apply(null, promises).done(function() {
            
    //         $('.app-loader').hide();
    //         setTimeout(function(){
    //             window.location.reload();
    //         },1000);
    //     });
    // }

    function checkSingle(as_id)
    {
        if($('#check_'+as_id).is(':checked')){
            $('#benefit_'+as_id).data('checked',1);
        }else{
            $('#benefit_'+as_id).data('checked',0);
        }
        getSum();
    }

    function getSum()
    {
        var total = 0; 
        var emp = 0; 
        $('.payment-amount').each(function( index ) {
            if($(this).val() && $(this).data('checked') == 1){
            // if($(this).val()){
                total += parseInt($(this).val()); 
                emp++; 
            }
        });
        var totalS = parseFloat(total);
        $('.total-top-amount').text(totalS);
        $('.total-amount').text(total);
        $('.total-employee').text(emp);
        if(emp > 0){
            $(".reject-btn-process").attr('disabled', false);
            $(".approve-btn-process").attr('disabled', false);
        }else{
            $(".reject-btn-process").attr('disabled', true);
            $(".approve-btn-process").attr('disabled', true);
        }
    }

    function checkAllGroupRecurit(val){
        var id = '';
      if($(val).is(':checked')){
        $('.checkbox-inc').prop("checked", true);
        $('.payment-amount').data('checked',1);
       
      }else{
        $('.checkbox-inc').prop("checked", false);
        $('.payment-amount').data('checked',0);
      }
      getSum();
    }

    $(document).ready(function() {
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
    function getApprovalData(id){
        $('.unit').each(function() {
            $(this).prop("checked", false);
        });
        $("#unit").prop("checked", false);
        $("#unit-"+id).prop("checked", true);
        advFilter();
    }
    $(document).on('click', '.process-action', function(event) {
        event.preventDefault();
        var name = $(this).data('name');
        var associate = $(this).data('associate');
        var id = $(this).data('id');
        var laid = $(this).data('laid');
        var as_doj = $(this).data('as-doj');
        var yearMonth = $(this).data('year-month');
        $("#modal-title-common").html(' Leave Process - '+name);
        $('#right_modal_common').modal('show');
        $("#content-result-common").html(loaderContent);
        var url = '';
        url = "{{ url('hr/timeattendance/leave-approval-single') }}";
        $.ajax({
            url: url,
            type: "GET",
            data:{
                id:id,
                associate:associate,
                laid: laid,
                as_doj: as_doj,
                page_type: 'approval',
                yearMonth: yearMonth
            },
            success: function(response){
              // console.log(response);
                if(response !== 'error'){
                  setTimeout(function(){
                    $("#content-result-common").html(response);
                  }, 500);
                }else{
                  console.log(response);
                }
            }
        });
    });
    $(document).on("click", ".job_card, .maternity_benefit, .partial_salary", function(e) {
        var name = $(this).data('name');
        var associate = $(this).data('associate');
        var yearMonth = $(this).data('year-month');
        var id = $(this).data('id');
        var salary_date = $(this).data('salary-date');
        var type = $(this).data('type');
        $("#right-modal-title").html(' Job Card - '+name);
        $('#right_modal_common').modal('show');
        $("#content-result-common").html(loaderContent);
        var url = '';
        if(type === 'jobcard'){
            url = "{{ url('hr/reports/job-card-report') }}?associate="+associate+'&month_year='+yearMonth;
            
        }else if(type === 'benefit'){
            url = '{{ url('hr/preview/maternity-benefits') }}/'+id;
        }else if(type === 'partial'){
            url = '{{ url('hr/preview/partial-salary') }}?associate_id='+associate+'&salary_date='+salary_date;
        }
        $.ajax({
            url: url,
            type: "GET",
            success: function(response){
              // console.log(response);
                if(response !== 'error'){
                  setTimeout(function(){
                    $("#content-result-common").html(response);
                  }, 1000);
                }else{
                  console.log(response);
                }
            }
        });
    });

    $(document).on("click", ".associate-right", function(e) {
        $(".auditpopover").hide();
        $(this).parent().find('.auditpopover').toggle(100);
    });
    $(document).on("click", ".audit-fail-btn", function(e) {
        $(".cancleAuditPopover").hide();
        $(this).parent().find('.cancleAuditPopover').toggle(100);
        var ids = $(this).parent().find('.cancleAuditPopover').attr('id');
        var idsplit = ids.split('-');
        setTimeout(function() { $("#cancle-"+idsplit[1]).focus() }, 500);
    });
    $(document).on("contextmenu", ".associate-right", function(e) {
        // Show contextmenu
        $(".context-menu").hide();
        $(this).parent().find('.context-menu').toggle(100).css({
          display:"block",
            left: "70px"
        });
          
        // disable default context menu
        return false;
    });

    // Hide context menu
    $(document).bind('contextmenu click',function(){
        $(".context-menu").hide();
    });

    $(document).mouseup(function(e) 
    {
        var auditpopover = $(".auditpopover");
        var cancleAuditPopover = $(".cancleAuditPopover");
        if (!auditpopover.is(e.target) && auditpopover.has(e.target).length === 0) 
        {
            auditpopover.hide();
        }
        if (!cancleAuditPopover.is(e.target) && cancleAuditPopover.has(e.target).length === 0) 
        {
            cancleAuditPopover.hide();
        }
    });
</script>
@endpush

@endsection
