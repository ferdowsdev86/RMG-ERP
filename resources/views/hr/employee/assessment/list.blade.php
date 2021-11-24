@extends('hr.layout')
@section('title', 'Assessment List')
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
                <li class="active">Assessment List</li>
                <li class="top-nav-btn">
                  {{-- <a href="{{ url('hr/employee/assessment-pending-list') }}" class="btn btn-sm btn-outline-warning text-black" data-toggle="tooltip" data-placement="top" title="" data-original-title="Assessment pending list" style="font-size: 13px; line-height: 20px;"><i class="lar la-pause-circle"></i> On Pending</a> --}}
                  {{-- <a href="{{ url('hr/employee/assessment-list') }}" class="btn btn-sm btn-outline-primary " data-toggle="tooltip" data-placement="top" title="" data-original-title="Assessment List" style="font-size: 13px; line-height: 20px;"><i class="fa fa-list"></i> List</a> --}}
                 
                  
                </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        
        <div class="row">
            <div class="col">
              <form role="form" method="get" action="{{ url("hr/employee/assessment-list-report") }}" id="formReport">
                
                <div class="iq-card" id="result-section">
                      <div class="iq-card-header d-flex mb-0">
                         <div class="iq-header-title w-100">
                            <div class="row">
                              <div style="width: 10%; float: left; margin-left: 15px; margin-top: 2px;">
                                <div id="result-section-btn">
                                  <button type="button" class="btn btn-sm btn-primary hidden-print" onclick="printDiv('report_section')" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report"><i class="las la-print"></i> </button>
                                </div>
                              </div>
                              <div class="text-center" style="width: 47%; float: left">
                                
                              </div>

                              <input type="hidden" id="reportFormat" name="report_format" value="1">
                              <input type="hidden" name="report_by" value="list">
                              <div style="width: 40%; float: left">
                                <div class="row">
                                  <div class="col-3 p-0">
                                      {{-- <div class="form-group has-float-label has-required ">
                                        <input type="month" class="report_date form-control month-report" id="yearMonth" name="year_month" placeholder=" Month-Year" required="required" value="" max="{{ date('Y-m') }}" autocomplete="off">
                                        <label for="yearMonth">Month</label>
                                      </div> --}}
                                  </div>
                                  <div class="col-4 pr-0">
                                    <div class="format">
                                      
                                      <div class="form-group has-float-label select-search-group mb-0">
                                          <?php
                                            
                                            $type = ['as_unit_id'=>'Unit','as_location'=>'Location','as_department_id'=>'Department','as_designation_id'=>'Designation','as_section_id'=>'Section','as_subsection_id'=>'Sub Section'];
                                            if(auth()->user()->hasRole('Super Admin')){
                                              $selectGroup = 'as_unit_id';
                                            }else{
                                              $selectGroup = 'as_department_id';
                                            }
                                          ?>
                                          
                                          {{ Form::select('report_group', $type, $selectGroup, ['class'=>'form-control capitalize', 'id'=>'reportGroupHead']) }}
                                          <label for="reportGroupHead">Report Format</label>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="col-5 pl-0">
                                    <div class="text-right">
                                      <a class="btn view no-padding clear-filter" data-toggle="tooltip" data-placement="top" title="" data-original-title="Clear Filter">
                                        <i class="las la-redo-alt" style="color: #f64b4b; border-color:#be7979"></i>
                                      </a>
                                      <a class="btn view no-padding filter" data-toggle="tooltip" data-placement="top" title="" data-original-title="Advanced Filter">
                                        <i class="fa fa-filter"></i>
                                      </a>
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
                          
                        </div>
                      </div>
                    </div>
              </form>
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
    <hr class="mt-2">
    <div class="form-group mb-2">
      <label for="" class="m-0 fwb">Report Category </label>
      <hr class="mt-2">
      <div class="row">
        <div class="col pr-0">
            <div class="custom-control custom-radio custom-control-inline">
              <input type="radio" id="customRadio5" name="report_cat" class="custom-control-input" value="" checked>
              <label class="custom-control-label" for="customRadio5"> All </label>
            </div>
            <div class="custom-control custom-radio custom-control-inline">
              <input type="radio" id="customRadio6" name="report_cat" class="custom-control-input" value="1">
              <label class="custom-control-label" for="customRadio6"> Assessment </label>
            </div>
            <div class="custom-control custom-radio custom-control-inline">
              <input type="radio" id="customRadio7" name="report_cat" class="custom-control-input" value="0">
              <label class="custom-control-label" for="customRadio7"> Assessment Pending </label>
            </div>
        </div>
      </div>
    </div>
    <hr class="mt-2">
    <div class="row">
        <div class="col pr-0">
            <div class="form-group has-float-label select-search-group">
                <select name="type" class="form-control capitalize select-search" id="assessment_type">
                    <option selected="" value="yearly">Yearly</option>
                    <option value="half-year">Half Year</option>
                    <option value="quarter-year">Quarter Year</option>
                    <option value="range">Month Range</option>
                </select>
                <label for="assessment_type">Report Type</label>
            </div>
        </div>
        
      </div>
      <hr class="mt-2">
      <div class="row">
        <div class="col pr-0">
            <div id="yearly-section" class="assess_type">
                <div class="row">
                    <div class="col-12">
                        <div class="form-group has-float-label has-required select-search-group">
                            <input type="year" id="year" name="year" placeholder="Y" required="required" value="{{ date('Y') }}" autocomplete="off" class="form-control"> 
                            <label for="year"> Year </label>
                        </div>
                    </div>
                </div>
            </div>
            <div id="half-year-section" class="hide assess_type">
                <div class="row">
                    <div class="col-12">
                        <div class="form-group has-float-label select-search-group">
                            <select name="half_year" class="form-control capitalize select-search" id="half_year">
                                <option selected="" value="first_half">First Year</option>
                                <option value="second_half">Second Year</option>
                            </select>
                            <label for="half_year">Half Year</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group has-float-label has-required select-search-group">
                            <input type="year" id="year" name="year" placeholder="Y" required="required" value="{{ date('Y') }}" autocomplete="off" class="form-control"> 
                            <label for="year"> Year </label>
                        </div>
                    </div>
                </div>
            </div>
            <div id="quarter-year-section" class="hide assess_type">
                <div class="row">
                    <div class="col-12">
                        <div class="form-group has-float-label select-search-group">
                            <select name="quarter_year" class="form-control capitalize select-search" id="quarter_year">
                                <option selected="" value="first_quarter">First Quarter</option>
                                <option value="second_quarter">Second Quarter</option>
                                <option value="third_quarter">Third Quarter</option>
                            </select>
                            <label for="quarter_year">Quarter Year</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group has-float-label has-required select-search-group">
                            <input type="year" id="year" name="year" placeholder="Y" required="required" value="{{ date('Y') }}" autocomplete="off" class="form-control"> 
                            <label for="year"> Year </label>
                        </div>
                    </div>
                </div>
            </div>
            <div id="range-section" class="hide assess_type">
                <div class="row">
                    
                    <div class="col-12">
                        <div class="form-group has-float-label has-required select-search-group">
                            <input type="month" id="start_month" name="start_month" placeholder="Y" required="required" value="{{ date('Y-m') }}" autocomplete="off" class="form-control"> 
                            <label for="start_month"> Start Month </label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group has-float-label has-required select-search-group">
                            <input type="month" id="end_month" name="end_month" placeholder="Y" required="required" value="{{ date('Y-m') }}" autocomplete="off" class="form-control"> 
                            <label for="end_month"> End Month </label>
                        </div>
                    </div>
                </div>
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
