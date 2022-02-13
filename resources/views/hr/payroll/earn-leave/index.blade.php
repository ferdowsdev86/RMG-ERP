@extends('hr.layout')
@section('title', 'Earn Leave Process')
@section('main-content')
@push('css')
<style>
   
    .iq-card {
        border: 1px solid #ccc;
    }
    td .label {
      padding: 0px 5px !important;
      background: #daf0f3 !important;
      color: #000 !important;
      border-radius: 4px !important;
      font-weight: 400;
    }
    .bg-default{
      background-color: #fff !important;
      border: 1px solid #000;
    }
    .table-bordered th, .table-bordered td {
      border: 1px solid #aeaeae99;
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
        <li class="active"> Earn Leave</li>
      </ul><!-- /.breadcrumb -->
    </div>
    <div class="iq-accordion career-style mat-style  ">
        <div class="iq-card iq-accordion-block mb-3 accordion-active">
            <div class="active-mat clearfix">
              <div class="container-fluid">
                 <div class="row">
                    <div class="col-sm-12"><a class="accordion-title"><span class="header-title" style="line-height:1.8;"> Earn Leave Process </span> </a></div>
                 </div>
              </div>
            </div>
            <div class="accordion-details">
                <div class="row">
                    <div class="col">
                      <form role="form" method="post" action="{{ url('hr/payroll/earn-leave-process')}}" class="attendanceReport" id="attendanceReportEmp">
                        <div class="panel mb-0">
                            @csrf
                            <div class="panel-body pb-5" >
                                <div class="row">
                                    <div class="col-4">
                                        <div class="form-group has-float-label has-required select-search-group">
                                            {{ Form::select('unit_id', $unitList, null, ['placeholder'=>'Select Unit', 'id'=>'unit', 'style'=>'width:100%;', 'data-validation'=>'required', 'data-validation-error-msg'=>'The Unit field is required', 'required']) }}
                                            <label  for="unit"> Unit </label>
                                        </div>
                                    </div>
                                    <div class="col-2">
                                        <div class="form-group has-float-label has-required select-search-group">
                                            <input type="year" class="form-control" id="year" name="year" placeholder="Year" required="required" value="{{ (request()->year?request()->year:date('Y', strtotime('-1 year')) )}}" autocomplete="off" max="{{ date('Y') }}" />
                                            <label for="year"> Year </label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <button type="submit" class="btn btn-primary btn-sm activityReportBtn"><i class="fa fa-save"></i> Generate</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                  </div>
              </div>
           </div>
        </div>
        
    </div>
    <div class="page-content content-show" style="display: none;">
      <div class="panel w-100">
        <div class="panel-body">
          <div class="offset-1 col-10 h-min-400">
            <div id="result-data"></div>
          </div>
        </div>
      </div>
      
    </div><!-- /.page-content -->
  </div>
</div>
@push('js')
<script src="{{ asset('assets/js/moment.min.js')}}"></script>
<script type="text/javascript">
  
</script>
@endpush
@endsection