@php 
	$salaryMax = get_salary_max();
@endphp
@extends('hr.layout')
@section('title', 'Attendance Summary Report')
@push('css')
	<style type="text/css">
		.select2-container .select2-selection--multiple{
			height: 85px;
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
	                    <a href="#">Human Resource</a>
	                </li>
	                <li>
	                    <a href="#">Reports</a>
	                </li>
	                <li class="active">Attendance Summary Report</li>
	            </ul>
	        </div>
	    </div>
	    <div class="panel">
	    	<div class="panel-heading">
	    		<form id="formReport" role="form" method="get" action="{{ url("hr/reports/get_att_summary_report") }}" >
                    @csrf
		    		<div class="row pl-0">

		                <div class="col-sm-12 text-right">
		                	<button type="button" class="btn btn-sm btn-primary hidden-print"
                                onclick="printDiv('attendance-content')" data-toggle="tooltip"
                                data-placement="top" title=""
                                data-original-title="Print Report" style="font-size: 12px;"><i
                                class="las la-print"></i></button>
		                  	<a class="btn view no-padding clear-filter" data-toggle="tooltip" data-placement="top" title="" data-original-title="Clear Filter">
		                    	<i class="las la-redo-alt" style="color: #f64b4b; border-color:#be7979"></i>
		                  	</a>
		                  	<a class="btn view no-padding filter" data-toggle="tooltip" data-placement="top" title="" data-original-title="Advanced Filter">
		                    	<i class="fa fa-filter"></i>
		                  	</a>
		                  	{{-- <a class="btn view grid_view no-padding" data-toggle="tooltip" data-placement="top" title="" data-original-title="Summary Report View" id="1">
		                    	<i class="las la-th-large"></i>
		                  	</a>
		                  	<a class="btn view list_view no-padding" data-toggle="tooltip" data-placement="top" title="" data-original-title="Details Report View" id="0">
		                    	<i class="las la-list-ul"></i>
		                  	</a> --}}
		                </div>
		            </div>
	            </form>
                        
	    	</div>
	    	<div class="panel-body">
	    		<div class="result-data" id="result-data">
                          
                </div>
	    	</div>
	    </div>
	</div>
	<!------- include right nav filtering  -->
	@section('right-nav-top')
		<label class="m-0 fwb">Date</label>
		<hr class="mt-1">
		<div class="form-group has-float-label has-required mb-3">
			<input id="report_date" type="date" name="report_date" class="form-control" value="{{date('Y-m-d')}}" max="{{date('Y-m-d')}}">
			
		</div>
		<hr class="mt-2">
	@endsection
	@section('right-nav')
	  	{{-- <hr class="mt-2">
	  	<div class="form-group mb-2">
	    	<label for="" class="m-0 fwb">Salary</label>
	    	<hr class="mt-2">
	    	<div class="row">
	      		<div class="col-5 pr-0">
	        		<div class="form-group has-float-label has-required">
	          			<input type="number" class="report_date min_sal form-control" id="min_sal" name="min_sal" placeholder="Min Salary" required="required" value="0" min="0" max="{{ $salaryMax }}" autocomplete="off" />
	          			<label for="min_sal">Min</label>
	        		</div>
	      		</div>
	      		<div class="col-1 p-0" style="line-height: 35px;">
	        		<div class="c1DHiF text-center">-</div>
	      		</div>
	      		<div class="col-6 pl-0">
	        		<div class="form-group has-float-label has-required">
	          			<input type="number" class="report_date max_sal form-control" id="max_sal" name="max_sal" placeholder="Max Salary" required="required" value="{{ $salaryMax }}" min="0" max="{{ $salaryMax }}" autocomplete="off" />
	          			<label for="max_sal">Max</label>
	        		</div>
	      		</div>
	    	</div>
	  	</div>
 --}}
	  	<!----- exclude filtering ---->
	  	<hr class="mt-2">
	  	<label for="" class="m-0 fwb">Exclude</label>
	  	<hr class="mt-2">
	  	@php
	  		$departments = collect(department_by_id())->pluck('hr_department_name','hr_department_id');
	  		$sections = collect(section_by_id())->pluck('hr_section_name','hr_section_id');
	  		$subSections = collect(subSection_by_id())->pluck('hr_subsec_name','hr_subsec_id');
	  	@endphp

	  	<div class="form-group  has-float-label select-search-group" style="height:85px !important;">
            {{ Form::select('excludes[as_department_id][]', $departments, [], ['id'=>'exclude_department', 'class'=> 'form-control', 'multiple']) }} 
            <label  for="exclude_department"> Departments  </label>
        </div>

        <div class="form-group  has-float-label select-search-group" style="height:85px !important;">
            {{ Form::select('excludes[as_section_id][]', $sections, [], ['id'=>'exclude_section', 'class'=> 'form-control', 'multiple']) }} 
            <label  for="exclude_section"> Sections  </label>
        </div>

        <div class="form-group  has-float-label select-search-group" style="height:85px !important;">
            {{ Form::select('excludes[as_subsection_id][]', $subSections, [], ['id'=>'exclude_subsection', 'class'=> 'form-control', 'multiple']) }} 
            <label  for="exclude_subsection"> Sub-Sections  </label>
        </div>

	@endsection
	<!--- include right modal -->
	@include('common.right-navbar', ['filter_status' => 0 ])
@endsection

@push('js')
	<script type="text/javascript">

		/*$(document).on('click','#', function(){

		});*/
	</script>
@endpush