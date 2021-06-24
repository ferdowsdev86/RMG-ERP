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
		.popover-block-container .popover-icon {
		  background: none;
		  color: none;
		  border: none;
		  padding: 0;
		  outline: none;
		  cursor: pointer;
		}
		.popover-block-container .popover-icon i {
		  color: #04a0b2;
		  text-align: center;
		  margin-top: 4px;
		}

		.popover-header {
		  display: none;
		}

		.popover {
		  max-width: 306.6px;
		  border-radius: 6px;
		  border: none;
		  box-shadow: 2px 2px 10px 2px #d1d1d1;
		  color: #000;
		  width: 400px;

		}
		.popover-body hr{
			border-color: #000 !important;
		}
		.popover-body br{
			content: "";
			  margin: 2em;
			  display: block;
  			font-size: 35%;
		}


		.popover-body {
		    padding: 20px 49.4px 24px 24px;
		    z-index: 2;
		    line-height: 1.53;
		    letter-spacing: 0.1px;
		    font-size: 10px !important;
		    width: 400px;
		    
		}
		.popover-body .popover-close {
		  position: absolute;
		  top: 5px;
		  right: 10px;
		  opacity: 1;
		}
		.popover-body .popover-close .fa {
		  font-size: 16px;
		  font-weight: bold;
		  color: #04a0b2;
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
		    			<div class="col-sm-6">
		    				<button type="button" class="btn btn-sm btn-primary hidden-print"
                                onclick="printDiv('attendance-content')" data-toggle="tooltip"
                                data-placement="top" title=""
                                data-original-title="Print Report" style="font-size: 12px;"><i
                                class="las la-print"></i></button>
		    			</div>
		                <div class="col-sm-6 text-right">
		                	
		                  	<a class="btn view no-padding clear-filter" data-toggle="tooltip" data-placement="top" title="" data-original-title="Clear Filter">
		                    	<i class="las la-redo-alt" style="color: #f64b4b; border-color:#be7979"></i>
		                  	</a>
		                  	<a class="btn view no-padding filter" data-toggle="tooltip" data-placement="top" title="" data-original-title="Advanced Filter">
		                    	<i class="fa fa-filter"></i>
		                  	</a>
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
		$(document).ready(function(){
			advFilter();
		})
		$("[data-toggle=popover]").popover({
	        html : true,
	        trigger: 'focus',
	        content: function() {
	            var content = $(this).attr("data-popover-content");
	            return $(content).children(".popover-body").html();
	        }
	    });
	</script>
@endpush