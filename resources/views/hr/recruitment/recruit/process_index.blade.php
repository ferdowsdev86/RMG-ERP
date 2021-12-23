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
                    <a href="{{ url('hr/approval') }}"> Approval </a>
                </li>
                <li class="active">Recruitment Approval Process</li>
                {{-- <li class="top-nav-btn">
                    <a href="{{ url('hr/recruitment/recruit') }}" class="btn btn-sm btn-primary "><i class="fa fa-list"></i> Recruitment List</a>
                </li> --}}
                <li class="top-nav-btn">
                    <div id="unit-summery" class="inline"></div>
                    <button type="button" class="btn btn-sm btn-primary hidden-print print-hidden eligible-print" onclick="printDiv('print-section')" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report" style="display:none"><i class="las la-print"></i> </button>
                    <a class="btn view no-padding clear-filter" data-toggle="tooltip" data-placement="top" title="" data-original-title="Clear Filter">
                        <i class="las la-redo-alt" style="color: #f64b4b; border-color:#be7979"></i>
                    </a>
                      
                    <a class="btn view no-padding filter" data-toggle="tooltip" data-placement="top" title="" data-original-title="Advanced Filter">
                        <i class="fa fa-filter"></i>
                    </a>
                    <a target="_blank" href="{{ url('hr/recruitment/recruit') }}" class="btn view no-padding filter" data-toggle="tooltip" data-placement="top" title="" data-original-title="Recruitment List">
                        <i class="las la-list"></i>
                    </a>
                </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        
        <div class="row">
            <div class="col">
              <form role="form" method="get" action="{{ url("hr/recruitment/recruit-approval-list") }}" id="formReport">
                
                <div class="iq-card m-0" id="result-section">
                  {{-- <div class="iq-card-header d-flex pb-3">
                     <div class="iq-header-title w-100">
                        <div class="row">
                          <div style="width: 25%; float: left; margin-left: 15px; margin-top: 2px;">
                            <div id="result-section-btn">
                                <h4>Recruitment Approval Process</h4>
                                
                            </div>
                          </div>
                          
                          <div style="width: 70%; float: left">
                            <div class="row">
                              <div class="col-3 p-0">
                                  
                              </div>
                              <div class="col-2 pr-0">
                                
                              </div>
                              <div class="col-7 pl-0">
                                <div class="text-right">
                                    <div id="unit-summery" class="inline"></div>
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
                  </div> --}}
                  
                </div>
              </form>
            </div>
        </div>
        <div class="iq-card">
            <div class="iq-card-body">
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
                    // if(res.status === 'success'){
                    //     window.location.reload();
                    // }
                    
                },
                error: function (reject) {
                }
            });

            promises.push(request);

        }

        $.when.apply(null, promises).done(function() {
            
            $('.app-loader').hide();
            setTimeout(function(){
                window.location.reload();
            },1000);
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
    function getApprovalData(id){
        $('.unit').each(function() {
            $(this).prop("checked", false);
        });
        $("#unit").prop("checked", false);
        $("#unit-"+id).prop("checked", true);
        advFilter();
    }

    function selectedGroup(id){
        $("#modal-title-common").html(' Single View Details');
        $('#right_modal_common').modal('show');
        $("#content-result-common").html(loaderContent);
        $.ajax({
            url: '{{ url('hr/recruitment/recruit-single-approval-view/') }}'+'/'+id,
            type: "GET",
            success: function(response){
                if(response != 'error'){
                    $("#content-result-common").html(response);
                }
                
            }
        });

    }
    
</script>
@endpush

@endsection
