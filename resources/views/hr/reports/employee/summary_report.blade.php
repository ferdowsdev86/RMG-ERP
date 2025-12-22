@php
	$unit = unit_by_id();
	$location = location_by_id();
	$floor = floor_by_id();
	$line = line_by_id();
	$libArea = area_by_id();
	$libDepartment = department_by_id();
	$libSection = section_by_id();
	$libSubSection = subSection_by_id();

@endphp


{{-- looping through ot and non ot --}}
@php
	$urldata = http_build_query($request) . "\n";
@endphp
{{-- <a href='{{ url("hr/reports/get_att_summary_report?$urldata")}}&export=excel' target="_blank" class="btn btn-sm btn-info hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download" style="position: absolute;top: 10px;left: 60px;font-size: 12px;"><i class="fa fa-file-excel-o"></i></a> --}}

<div id="attendance-content"> 
	<style type="text/css">
		.center{text-align: center!important;}
		.dept-title{
			text-align: left;
    		/*background: #ceebee;*/
    		font-weight: bold;
		}
		.sec-title{
    		font-weight: 600;
    		color: #2995e2 !important
		}
		.bg-default{background: #dfdfdf;}
		.bg-custom{background: #d5edf0;}
		.bg-shadow{background: #fcece2;}
		.table th, .table td {padding: 2px 5px;}
		.text-right{text-align:right;}
		/*.text-center{text-align:center;}*/
		.subhead-left-text {
		    text-align: left;
		    font-size: 13px;
		    width: 28%;
		    display: inline-block;
		    vertical-align: inherit;
		}
		.subhead-right-text {
		    font-size: 13px;
		    display: inline-block;
		    width: 70%;
		    padding-right: 8px;
		    vertical-align: top;
		}
		.tag-title{
		    background: #f1e9e6;
		    text-align: center;
		    margin: 10px 0;
		}
		.flex{display: flex;}
		h3{
			font-weight: bold;
			font-size: 20px !important;
		}
		.info-box{
		    width: 100px;
		    border: 1px solid #d1d1d1;
		    border-radius: 5px;
		    padding: 10px;
		    text-align: center;
		    margin: 5px;
		}
		.info-box span{display: block;}
		.info-box span.number{
		    display: block;
		    font-size: 18px;
		    font-weight: 500;
		    color: #089eaf;
		}
		@media print {
			b{font-size: 8pt !important;}
			span{font-size: 8pt !important;}
			table{border: none!important;}
			.popover-block-container{display: none !important;}
		}
	</style>
	<div style="text-align: center;margin-bottom: 10px;">
		<h2 style="margin-bottom:10px;">Employee Summary Report</h2>
		<!-- <h4 style="margin-bottom: 15px;"> 	Unit : 
			@php
				if($request['unit'] != null){
					foreach($request['unit'] as $un){
						echo $unit[$un]['hr_unit_short_name']??'';
						echo ', ';
					}
				}else{
					echo 'ALL';
				}
			@endphp
		</h4> -->
    	
	</div>
<div style="display: flex;">
	<input type="hidden" id="query_params" value="{{http_build_query($request)}}">
	<div style="width:60%">
		<p class="flex"> <b class="subhead-left-text">	Date : </b>
    			<b class="subhead-right-text"> {{date('d F, Y', strtotime($request->report_date))}}</b>
    		</p>
    		@if(isset($request['unit']))
    		<p class="flex"> <b class="subhead-left-text">	Unit : </b> <span class="subhead-right-text">
    				@php
						if($request['unit'] != null){
							foreach($request['unit'] as $un){
								echo $unit[$un]['hr_unit_short_name']??'';
								echo ', ';
							}
						}else{
							echo 'ALL';
						}
					@endphp
    			</span>
    		</p>
    		@endif
    		@if(isset($request['location']))
    		<p class="flex"> <b class="subhead-left-text">	Location : </b> <span class="subhead-right-text">
    				@php
    					if($request['location'] != null){
    						foreach($request['location'] as $lo){
    							echo $location[$lo]['hr_location_short_name']??'';
    							echo ', ';
    						}
    					}else{
    						echo 'ALL';
    					}
    				@endphp
    			</span>
    		</p>
    		@endif
    	
    		@if(isset($request['otnonot']) && $request['otnonot'] != null)
    		<p class="flex"> 
    			<b class="subhead-left-text"> OT/Non-OT : </b>
    			<span class="subhead-right-text">
    				@if($request['otnonot'] == 1) OT @elseif($request['otnonot'] == 0) Non-OT @endif
    			</span>
    		</p>
    		@endif
    		@if(isset($request['floor_id']) && $request['floor_id'] != null)
    		<p class="flex"> 
    			<b class="subhead-left-text">	Floor : </b>
    			<span class="subhead-right-text">
	    			{{($floor[$request['floor_id']]['hr_floor_name']??'')}}
	    		</span>
    		</p>
    		@endif
    		@if(isset($request['line_id']) && $request['line_id'] != null)
    		<p class="flex"> <b class="subhead-left-text">	Line : </b><span class="subhead-right-text"> 
    			{{($line[$request['line_id']]['hr_line_name']??'')}}
    			</span>
    		</p>
    		@endif
    		@if(isset($request['area']) && $request['area'] != null)
    		<p class="flex"> <b class="subhead-left-text">	Area : </b><span class="subhead-right-text"> 
    			{{($libArea[$request['area']]['hr_area_name']??'')}}
    			</span>
    		</p>
    		@endif

    		{{-- checking departments --}}
    		@if(isset($request['excludes']['as_department_id']))
    			<p class="flex">
    				<b class="subhead-left-text">Departments :</b> 
    				<span class="subhead-right-text"> <span style="color:red;"> Excluding </span> 
    					@foreach($request['excludes']['as_department_id'] as $k => $d)
    						{{$libDepartment[$d]['hr_department_name']??''}},
    					@endforeach
    				</span>
    			</p>
    		@elseif(isset($request['department']) && $request['department'] != null)
    		<p class="flex"> <b class="subhead-left-text"> Department : </b><span class="subhead-right-text">
    			{{($libDepartment[$request['department']]['hr_department_name']??'')}}
    			</span>
    		</p>
    		@endif

    		{{-- checking sections --}}

    		@if(isset($request['excludes']['as_section_id']))
    			<p class="flex">
    				<b class="subhead-left-text">Sections :</b> 
    				<span class="subhead-right-text"> <span style="color:red;"> Excluding </span> 
    					@foreach($request['excludes']['as_section_id'] as $k => $d)
    						{{$libSection[$d]['hr_section_name']??''}},
    					@endforeach
    				</span>
    			</p>
    		@elseif(isset($request['section']) && $request['section'] != null)
    		<p class="flex"> <b class="subhead-left-text"> Section : </b><span class="subhead-right-text">
    			{{($libSection[$request['section']]['hr_section_name']??'')}}
    			</span>
    		</p>
    		@endif

    		{{-- checking subsections --}}
    		@if(isset($request['excludes']['as_subsection_id']))
    			<p class="flex">
    				<b class="subhead-left-text">Sub-Sections :</b> 
    				<span class="subhead-right-text"> <span style="color:red;"> Excluding </span> 
    					@foreach($request['excludes']['as_subsection_id'] as $k => $d)
    						{{$libSubSection[$d]['hr_subsec_name']??''}},
    					@endforeach
    				</span>
    			</p>
    		@elseif(isset($request['subSection']) && $request['subSection'] != null)
    		<p class="flex"> <b class="subhead-left-text"> Sub-section : </b><span class="subhead-right-text"> 
    			{{($libSubSection[$request['subSection']]['hr_subsec_name']??'')}}
    			</span>
    		</p>
    		@endif
	</div>
	<div style="width:40%">
		<table class="table table-bordered table-striped" style="border:none;">
			<thead class="table-success">
				<tr>
					<th>Unit</th>
					<th nowrap>OT Employee</th>
					<th nowrap>Non-OT Employee</th>
					<th class="center">Total</th>
				</tr>
			</thead>
			<tbody>
				@php $totalEmp = 0; $totalOtEmp = 0; $totalNonOtEmp = 0; @endphp
				@foreach($unitSummary as $key => $unit)
					<tr>
						<td>
							{{ $unit->unit_name }}
						</td>
						<td class="center">{{ $unit->ot_emp }}</td>
						<td class="center">{{ $unit->non_ot_emp }}</td>
						<td class="center">{{ $unit->unit_count }}</td>
						@php 
							$totalEmp += $unit->unit_count;
							$totalOtEmp += $unit->ot_emp;
							$totalNonOtEmp += $unit->non_ot_emp;
							$totalEmp += $unit->unit_count;
						 @endphp
					</tr>
				@endforeach
				
			</tbody>
			<tfoot>
				<tr>
					<th>Total</th>
					<th class="center">{{ $totalOtEmp }}</th>
					<th class="center">{{ $totalNonOtEmp }}</th>
					<th class="center">{{ $totalEmp }}</th>
				</tr>
			</tfoot>
		</table>

	</div>
</div>
<p><small style="color: #000;margin-top:5px;">*Employee report generated till {{date('d F, Y h:i A')}} </small></p>
<table class="table table-bordered">
	<thead class="table-info">
		<tr>
		    <th class="center">Unit</th>
		    <th class="center">Area</th>
		    <th class="center">Department</th>
		    <th class="center">Section</th>
		    <th class="center">Employee</th>
		</tr>
	</thead>

	<tbody>

	@foreach($getEmployee as $uKey => $unit)

	    @php
	        // Count total section rows under unit
	        $unitRowspan = $unit->data->sum(fn($area) =>
	            $area->data->sum(fn($dept) =>
	                $dept->data->count()
	            )
	        );
	        $unitPrinted = false;
	    @endphp

	    @foreach($unit->data as $aKey => $area)

	        @php
	            $areaRowspan = $area->data->sum(fn($dept) =>
	                $dept->data->count()
	            );
	            $areaPrinted = false;
	        @endphp

	        @foreach($area->data as $department)

	            @php
	                $deptRowspan = $department->data->count();
	                $deptPrinted = false;
	            @endphp

	            @foreach($department->data as $section)
	            <tr>

	                {{-- UNIT --}}
	                @unless($unitPrinted)
	                    <td rowspan="{{ $unitRowspan }}">
	                        {{ $unit->unit_name }} (<strong>{{ $unit->unit_count }}</strong>)
	                    </td>
	                    @php $unitPrinted = true; @endphp
	                @endunless

	                {{-- AREA --}}
	                @unless($areaPrinted)
	                    <td rowspan="{{ $areaRowspan }}">
	                        {{ $area->area_name }} (<a class="text-primary" onclick="fetchEmployeeList('as_area_id',{{ $area->area_id }}, 'area', {{ $aKey }},{{ $uKey }})"><strong>{{ $area->area_count }}</strong></a>)
	                    </td>
	                    @php $areaPrinted = true; @endphp
	                @endunless

	                {{-- DEPARTMENT --}}
	                @unless($deptPrinted)
	                    <td rowspan="{{ $deptRowspan }}">
	                        {{ $department->department_name }} (<a class="text-primary" onclick="fetchEmployeeList('as_department_id',{{ $department->department_id }}, 'department', {{ $aKey }},{{ $uKey }})"><strong>{{ $department->department_count }}</strong></a>)
	                    </td>
	                    @php $deptPrinted = true; @endphp
	                @endunless

	                {{-- SECTION --}}
	                <td>
	                    {{ $section->section_name }}
	                </td>

	                {{-- EMPLOYEE COUNT --}}
	                <td class="center">
	                    <a class="text-primary" onclick="fetchEmployeeList('as_section_id',{{ $section->section_id }}, 'section', {{ $aKey }},{{ $uKey }})">{{ $section->section_count }}</a>
	                </td>

	            </tr>
	            @endforeach

	        @endforeach

	    @endforeach

	@endforeach

	</tbody>
	</table>

</div>

<script type="text/javascript">
	$("[data-toggle=popover]").popover({
	        html : true,
	        trigger: 'focus',
	        content: function() {
	            var content = $(this).attr("data-popover-content");
	            return $(content).children(".popover-body").html();
	        }
	    });
	function onClickFilterDetails(subsecid = null, ot_non_ot_status = null) {
	    let location  = $('#filter_location').val();
	    let params    = $('#details_params').val();
	    $("#content-result-drawer_emp").html(loaderContent);
	    let fetchUrl = "{{ url('hr/reports/get_employee_details_report') }}?"
		        + params;
		console.log(ot_non_ot_status)
		if(location) fetchUrl +='&filter_location='+location;
		if(subsecid) fetchUrl +='&filter_sub_section='+subsecid;
		if(ot_non_ot_status) fetchUrl +='&filter_ot_nonot='+ot_non_ot_status;

	    $.ajax({
	        url: fetchUrl,
	        type: "GET",
	        success: function(response){
	            if(response !== 'error'){
	                setTimeout(function(){
	                    $("#content-result-drawer_emp").html(response);
	                }, 1000);
	            }
	        }
	    });
	}
</script>