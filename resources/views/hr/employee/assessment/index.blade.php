@extends('hr.layout')
@section('title', 'Assessment')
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
                    <a href="#"> Employee </a>
                </li>
                <li class="active">Assessment</li>
                <li class="top-nav-btn">
                  <a href="{{ url('hr/employee/assessment-on-approval-pending') }}" class="btn btn-sm btn-outline-warning text-black" data-toggle="tooltip" data-placement="top" title="" data-original-title="Assessment pending list" style="font-size: 13px; line-height: 20px;"><i class="lar la-pause-circle"></i> On Pending</a>
                  <a href="{{ url('hr/employee/assessment-list') }}" class="btn btn-sm btn-outline-primary " data-toggle="tooltip" data-placement="top" title="" data-original-title="Assessment List" style="font-size: 13px; line-height: 20px;"><i class="fa fa-list"></i> List</a>
                  <a class="btn view no-padding clear-filter" data-toggle="tooltip" data-placement="top" title="" data-original-title="Clear Filter">
                    <i class="las la-redo-alt" style="color: #f64b4b; border-color:#be7979"></i>
                  </a>
                  <a class="btn view no-padding filter" data-toggle="tooltip" data-placement="top" title="" data-original-title="Advanced Filter">
                    <i class="fa fa-filter"></i>
                  </a>
                  
                </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        
        <div class="row">
            <div class="col">
              <form role="form" method="get" action="{{ url("hr/employee/assessment-on-review") }}" id="formReport">
                
                <div class="iq-card mb-0" id="result-section" ></div>
              </form>
            </div>
        </div>
        <div class="iq-card " id="report-section">
            <div class="iq-card-body p-0">
                <div class="approval-result" id="result-data">
                  <div class="row justify-content-center">
                      <div class="col-sm-8 text-center">
                         <div class="iq-comingsoon-info">
                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Advanced Filter" class="btn filter" style="font-size: 50px; color: #027581;"><i class="fa fa-filter"></i></a>
                            <h2 class="mb-4">First choose selection from the filter above.</h2>
                            
                         </div>
                      </div>
                   </div>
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
        $(".filter").click();
    });
    $(document).on('click', '.filterBtnSubmit', function(e) {
      $('#report-section').removeClass('hide');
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
    
    $(document).on('click','#submission-button', function(e) {

      if (confirm("Want to proceed?")) {
        $('.app-loader').show();
        var data = $('#assessment-action').getForm2obj();
        const chunksize = 100;
        const assessment = Object.keys(data.assessment).reduce((c, k, i) => {
          if (i % chunksize == 0) {
            c.push(Object.fromEntries([[k, data.assessment[k]]]));
          } else {
            c[c.length - 1][k] = data.assessment[k];
          }
          return c;
        }, []);

        // apply promise for one after one request
        var promises = [];
        var formAction = $("#assessment-action").attr("action");
        for (i = 0; i < assessment.length; i++) {

            var request = $.ajax({
                type: "POST",
                url: formAction,
                data : {
                    _token : data._token,
                    effective_date : data.effective_date,
                    type : data.assessment_type,
                    half_year : data.half_year,
                    quarter_year : data.quarter_year,
                    start_month : data.start_month,
                    end_month : data.end_month,
                    year : data.year,
                    issue : data.issue,
                    assessment : assessment[i],
                },
                success: function(res)
                {
                    console.log(res);
                    // $('.app-loader').hide();
                    if(res.status != 'success'){
                        $.notify(res.msg,'error');
                    }
                    
                },
                error: function (reject) {
                }
            });

            promises.push(request);

        }

        $.when.apply(null, promises).done(function() {
            $("#result-data").html('');
            $('.app-loader').hide();
            $.notify('Assessment saved successfully!','success');
            
        })
      }
        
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
                $("#assessment-table tbody tr").addClass("hide");
                $("tr[class*='"+v+"']").removeClass("hide"); 
                $("#check-all").addClass("hide"); 
            }
        }else{
            $("#assessment-table tbody tr").removeClass("hide");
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
        var emp = 0; 
        $('.result-assessment').each(function( index ) {
            if($(this).data('checked') == 1){
                emp++; 
            }
        });
        $('.total-employee').text(emp);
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
   
    $(document).on('keyup','#global-result', function(){
        var per = $('#global-result').val();
        
        if(per !== '' && per != undefined){
            $('.result-assessment').each(function( index ) {
                if($(this).data('checked') == 1){
                  $(this).val(per);
                }
            });
        }else{
            $('.result-assessment').each(function( index ) {
                $(this).val('');
            });
        }
    });
    function checkAllGroupAssessment(val){
        var id = '';
        // console.log('hi');
      if($(val).is(':checked')){
        $('.checkbox-inc').prop("checked", true);
        $('.result-assessment').data('checked',1);
       
      }else{
        $('.checkbox-inc').prop("checked", false);
        $('.result-assessment').data('checked',0);
      }
      getSum();
    }
    $(document).on('click', '.issue-type', function(event) {
      if($(this).val() === 'doj'){
        $("#start_month").attr('disabled', true);
      }else{
        $("#start_month").attr('disabled', false);
      }
    });
    $(document).on('change', '#assessment_type', function(event) {
      $('.assess_type').each(function( index ) {
          $(this).addClass('hide');
      });
      var typeValue = $(this).val();
      $("#"+typeValue+"-section").removeClass('hide');
    });
</script>
@endpush

@endsection
