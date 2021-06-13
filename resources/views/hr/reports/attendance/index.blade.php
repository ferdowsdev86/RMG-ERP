@php 
	$salaryMax = get_salary_max();
@endphp
@extends('hr.layout')
@section('title', 'Attendance Summary Report')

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
    	<div class="panel-body">

    		
    	</div>
    </div>
</div>
<!------- include right nav filtering  -->
@section('right-nav-top')
@endsection
@section('right-nav')
  	<hr class="mt-2">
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
@endsection
@include('common.right-navbar', ['filter_status' => 0 ])
@endsection