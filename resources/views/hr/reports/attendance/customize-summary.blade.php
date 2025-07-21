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
		<h2 style="margin-bottom:10px;">Daily Attendance Summary Report</h2>
		<h4 style="margin-bottom: 15px;"> 	Unit : 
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
		</h4>
    	
	</div>
<div style="display: flex;">
	<input type="hidden" id="query_params" value="{{http_build_query($request)}}">
	<div style="width:40%">
		<p class="flex"> <b class="subhead-left-text">	Date : </b>
    			<b class="subhead-right-text"> {{date('d F, Y', strtotime($date))}}</b>
    		</p>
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
    		@php
				$tp = $attSummary->sum('p');
				$tp_emp = $attSummary->sum('mmr_emp');
				$tt = $attSummary->sum('t');
				$tu = $attSummary->sum('u');
				$ab = $attSummary->sum('a');
				$otu = $tt - $tu;
				
				if($ab == 0 && $otu == 0) {
					$tperot = 0;
				}else {
					$tperot = round(($ab/($otu == 0?1:$otu))*100,2);
				}
				if($tp_emp == 0 && $presentOp == 0) {
					$mmrOld = 0;
				}else {
					$mmrOld = number_format($tp_emp / ($empOp == 0 ? 1 : $empOp), 3, '.', '');
				}
				if($tt == 0 && $empOp == 0) {
					$mmr = 0;
				}else {
					$mmr = round($tt/($empOp == 0?1:$empOp),2);
				}
			@endphp
    		@if($date == date('Y-m-d'))
    		<p class="flex"><b class="subhead-left-text">Performing Shift : </b> <span class="subhead-right-text">{{ count($runningShift)}}/{{count($allShift) }} </span> </p>
    		{{-- <p class="flex"><b class="subhead-left-text">Enrolled Shift : </b> <span class="subhead-right-text">{{ implode(", ",$runningShift) }} </span> </p> --}}
    		@endif
    		<p class="flex"><b class="subhead-left-text">Total Operator : </b> <span class="subhead-right-text text-primary"> {{ $empOp }} </span> </p>
    		<!-- <p class="flex"><b class="subhead-left-text">MMR Enroll : </b> <span class="subhead-right-text text-primary"> {{ $mmr }} </span> </p> -->
    		<p class="flex"><b class="subhead-left-text">MMR : </b> <span class="subhead-right-text text-primary mmr-click"> {{ $mmrOld }}</span> </p>
	</div>
	<div style="width:60%">
		<table class="table table-bordered" style="border:none;">
			<thead>
				<tr>
					<th>OT/NonOT</th>
					<th class="center">Total Enrolled</th>
					<th class="center">Shift Enrolled</th>
					<th class="center">Present</th>
					<th class="center">Absent</th>
					<th class="center">Holiday</th>
					<th class="center">Leave</th>
					<th class="center">Absent (%)</th>
				</tr>
				@foreach($attSummary as $key => $ot)
					<tr>
						
						@php 
							$ctot = $ot->t - $ot->u;
							$perot = round(($ot->a/($ctot == 0?1:$ctot))*100,2);
						@endphp
						<td>
							@if($key == 1) OT @else NonOT @endif
						</td>
						<td class="center">{{$ot->t}}</td>
						<td class="center">{{$ctot}}</td>
						<td class="center cursor-pointer text-primary" data-toggle="tooltip" data-placement="top" title="Preview  present employees" onclick="fetchEmployeeByStatus('P',{{$key}})">{{$ot->p}}</td>
						<td class="center cursor-pointer text-primary" data-toggle="tooltip" data-placement="top" title="Preview  absent  employees" onclick="fetchEmployeeByStatus('A',{{$key}})">{{$ot->a}}</td>
						<td class="center cursor-pointer text-primary" data-toggle="tooltip" data-placement="top" title="Preview  holiday employees" onclick="fetchEmployeeByStatus('H',{{$key}})">{{$ot->h}}</td>
						<td class="center cursor-pointer text-primary" data-toggle="tooltip" data-placement="top" title="Preview  leave  employees" onclick="fetchEmployeeByStatus('L',{{$key}})">{{$ot->l}}</td>

						<td class="center @if($perot > 80)bg-danger @elseif($perot > 50)bg-warning @elseif($perot > 0)bg-shadow @endif ">
							{{$perot}}
						</td>
					</tr>
				@endforeach
				<tr>
					
					<th>Total</th>
					<th class="center">{{$tt}}</th>
					<th class="center">{{$otu}}</th>
					<th class="center">{{$attSummary->sum('p')}}</th>
					<th class="center">{{$ab}}</th>
					<th class="center">{{$attSummary->sum('h')}}</th>
					<th class="center">{{$attSummary->sum('l')}}</th>
					<th class="center @if($tperot > 80)bg-danger @elseif($tperot > 50)bg-warning @elseif($tperot > 0)bg-shadow @endif ">
							{{$tperot}}
					</th>
				</tr>
			</thead>
		</table>

	</div>
</div>
<p><small style="color: #000;margin-top:5px;">*Attendance report generated till {{date('d F, Y h:i A')}} </small></p>

	
@foreach($attDetails as $key => $ot)
	<h3 class="tag-title"><strong>@if($key == 1) OT @else Non-OT @endif Holder </strong></h3>
	<div class="ot-content">
		<table class="table table-bordered" style="border:none;">
			<tr>
				<th>Department</th>
				{{-- <th>Section</th> --}}
				<th class="center">Budget</th>
				<th class="center">Total Enrolled</th>
				<th class="center">Shift Enrolled</th>
				<th class="center">Present</th>
				<th class="center">Absent</th>
				<th class="center">Holiday</th>
				<th class="center">Leave</th>
				<th class="center">Absent (%)</th>
			</tr>	
			
			@foreach($ot as $key2 => $department)
				<tr >
					@php
						$departmentName = $libDepartment[$key2]['hr_department_name']??'';
						$dt = $department->sum('t');
						$du = $department->sum('u');
						$dab = $department->sum('a');
						$dotu = $dt - $du;
						$dtperot = round(($dab/($dotu == 0?1:$dotu))*100,2);
						$depHeadColor = ($key2 == 52 || $key2 == 65) && $key == 1?'bg-custom':'';
					@endphp
					<td class="dept-title cursor-pointer text-primary" data-toggle="tooltip" data-placement="top" title="Preview {{$libDepartment[$key2]['hr_department_name']??''}} department's employees" onclick="getSeeEmployeeList('department',{{$key2}},{{$key}})"> {{ $departmentName }}</td>
					<td class="center {{ $depHeadColor }}">
						0
					</td>
					<td class="center cursor-pointer text-primary {{ $depHeadColor }}" data-toggle="tooltip" data-placement="top" title="Preview {{$departmentName}} department's employees" onclick="getSeeEmployeeList('department',{{$key2}},{{$key}})">
						{{$dt}}
					</td>
					<td class="center {{ $depHeadColor }}">
						{{$dotu}}
					</td>
					<td class="center cursor-pointer text-primary {{ $depHeadColor }}" data-toggle="tooltip" data-placement="top" title="Preview {{$departmentName}} department's present employees" onclick="getSeeEmployeeList('department',{{$key2}},{{$key}}, 'P')">
						{{$department->sum('p')}}
					</td>
					<td class="center cursor-pointer text-primary {{ $depHeadColor }}" data-toggle="tooltip" data-placement="top" title="Preview {{$departmentName}} department's absent employees" onclick="getSeeEmployeeList('department',{{$key2}},{{$key}}, 'A')">
						{{$dab}}
					</td>
					<td class="center cursor-pointer text-primary {{ $depHeadColor }}" data-toggle="tooltip" data-placement="top" title="Preview {{$departmentName}} department's holiday employees" onclick="getSeeEmployeeList('department',{{$key2}},{{$key}},'H')">
						{{$department->sum('h')}}
					</td>
					<td class="center cursor-pointer text-primary {{ $depHeadColor }}" data-toggle="tooltip" data-placement="top" title="Preview {{$departmentName}} department's on leave employees" onclick="getSeeEmployeeList('department',{{$key2}},{{$key}},'L')">
						{{$department->sum('l')}}
					</td>
					<td class="center @if($dtperot > 80)bg-danger @elseif($dtperot > 50)bg-warning @elseif($dtperot > 0)bg-shadow @endif ">
							{{$dtperot}}
					</td>
				</tr>
				@if(in_array($key2, [52, 65]) && $key == 1)
				@foreach($department as $key3 => $section)
					@php 
						$sectionName = $libSection[$key3]['hr_section_name']??'';
						$st = $section->t;
						$su = $section->u;
						$sab = $section->a;
						$sotu = $st - $su;
						$stperot = round(($sab/($sotu == 0?1:$sotu))*100,2);
						$sectionGroup = $attCusSubDetails[$key3]??'';
					@endphp
					<tr >
						<td class="sec-title cursor-pointer text-primary" data-toggle="tooltip" data-placement="top" title="Preview {{$libSection[$key3]['hr_section_name']??''}} section's employees" onclick="getSeeEmployeeList('section',{{$key3}},{{$key}})"> 
							&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; {{$sectionName}}  &nbsp; @if(in_array($key3, $secGroupKey)) ( Sub-Total ) @endif
						</td>
						<td class="center @if($sectionGroup != '') bg-default @endif">
							0
						</td>
						<td class="center cursor-pointer text-primary @if($sectionGroup != '') bg-default @endif" data-toggle="tooltip" data-placement="top" title="Preview {{$libSection[$key3]['hr_section_name']??''}} section's employees" onclick="getSeeEmployeeList('section',{{$key3}},{{$key}})">
							{{$st}}
						</td>
						<td class="center @if($sectionGroup != '') bg-default @endif">
							{{$sotu}}
						</td>
						<td class="center cursor-pointer text-primary @if($sectionGroup != '') bg-default @endif" data-toggle="tooltip" data-placement="top" title="Preview {{$libSection[$key3]['hr_section_name']??''}} section's present employees" onclick="getSeeEmployeeList('section',{{$key3}},{{$key}}, 'P')">
							{{$section->p}}
						</td>
						<td class="center cursor-pointer text-primary @if($sectionGroup != '') bg-default @endif" data-toggle="tooltip" data-placement="top" title="Preview {{$libSection[$key3]['hr_section_name']??''}} section's absent employees" onclick="getSeeEmployeeList('section',{{$key3}},{{$key}}, 'A')">
							{{$sab}}
						</td>
						<td class="center cursor-pointer text-primary @if($sectionGroup != '') bg-default @endif" data-toggle="tooltip" data-placement="top" title="Preview {{$libSection[$key3]['hr_section_name']??''}} section's holiday employees" onclick="getSeeEmployeeList('section',{{$key3}},{{$key}},'H')">
							{{$section->h}}
						</td>
						<td class="center cursor-pointer text-primary @if($sectionGroup != '') bg-default @endif" data-toggle="tooltip" data-placement="top" title="Preview {{$libSection[$key3]['hr_section_name']??''}} section's on leave employees" onclick="getSeeEmployeeList('section',{{$key3}},{{$key}},'L')">
							{{$section->l}}
						</td>
						<td class="center @if($stperot > 80)bg-danger @elseif($stperot > 50)bg-warning @elseif($stperot > 0)bg-shadow @endif ">
								{{$stperot}}
						</td>
					</tr>
					
					@if($sectionGroup != '')
					@foreach($sectionGroup as $key4 => $subsection)
					<tr class="subsection-row">
						@php 
							$subSecName = $libSubSection[$key4]['hr_subsec_name']??'Others';
							$ct = $subsection->t - $subsection->u;
							$per = round(($subsection->a/($ct == 0?1:$ct))*100,2);
						@endphp
						<td class="cursor-pointer text-primary" data-toggle="tooltip" data-placement="top" title="Preview {{$subSecName}} sub-section's employees" onclick="getSeeEmployeeList('subSection',{{$key4}},{{$key}})">
							&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; {{$subSecName}}
						</td>
						<td class="center">
							0
						</td>
						<td class="center cursor-pointer text-primary" data-toggle="tooltip" data-placement="top" title="Preview {{$subSecName}} sub-section's employees" onclick="getSeeEmployeeList('subSection',{{$key4}},{{$key}})">{{$subsection->t}}</td>
						<td class="center">{{$ct}}</td>
						<td class="center cursor-pointer text-primary" data-toggle="tooltip" data-placement="top" title="Preview {{$subSecName}} sub-section's present employees" onclick="getSeeEmployeeList('subSection',{{$key4}},{{$key}}, 'P')">{{$subsection->p}}</td>
						<td class="center cursor-pointer text-primary" data-toggle="tooltip" data-placement="top" title="Preview {{$subSecName}} sub-section's absent employees" onclick="getSeeEmployeeList('subSection',{{$key4}},{{$key}}, 'A')">{{$subsection->a}}</td>
						<td class="center cursor-pointer text-primary" data-toggle="tooltip" data-placement="top" title="Preview {{$subSecName}} sub-section's holiday employees" onclick="getSeeEmployeeList('subSection',{{$key4}},{{$key}},'H')">{{$subsection->h}}</td>
						<td class="center cursor-pointer text-primary" data-toggle="tooltip" data-placement="top" title="Preview {{$subSecName}} sub-section's on leave employees" onclick="getSeeEmployeeList('subSection',{{$key4}},{{$key}},'L')">{{$subsection->l}}</td>

						<td class="center @if($per > 80)bg-danger @elseif($per > 50)bg-warning @elseif($per > 0)bg-shadow @endif ">
							{{$per}}
						</td>
					</tr>
					@endforeach
					@endif

				@endforeach
				@endif
			@endforeach
			@php
				$typeWiseSum = $attSummary[$key];
				$typeCtot = $typeWiseSum->t - $typeWiseSum->u;
				$typePerot = round(($typeWiseSum->a/($typeCtot == 0?1:$typeCtot))*100,2);
			@endphp
			<tr>
				<td class="center"><b>Total @if($key == 1) OT @else Non-OT @endif Holder Summary</b></td>
				<td class="center"><b>0</b></td>
				<td class="center"><b>{{ $typeWiseSum->t }}</b></td>
				<td class="center"><b>{{ $typeCtot }}</b></td>
				<td class="center"><b>{{ $typeWiseSum->p }}</b></td>
				<td class="center"><b>{{ $typeWiseSum->a }}</b></td>
				<td class="center"><b>{{ $typeWiseSum->h }}</b></td>
				<td class="center"><b>{{ $typeWiseSum->l }}</b></td>
				<td class="center @if($typePerot > 80)bg-danger @elseif($typePerot > 50)bg-warning @elseif($typePerot > 0)bg-shadow @endif "><b>
					{{$typePerot}}</b>
				</td>
			</tr>
		</table>
	</div>
	<div style="page-break-after: always;"></div>
@endforeach
</div>
<div class="modal fade apps-modal" id="mmr-modal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="height:420px;width: 400px;left: 25%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 200px;margin-bottom: 50px;">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
            <div class="content-area pt-4 pl-4 pb-0">
                <h4 class="font-weight-bold text-center">MMR Employee Details</h4>
            </div>
            <div id="po-priority" class="pb-1" style="overflow:auto">
                <div class="panel">
                    <div class="panel-body">
                        <table class="table table-bordered table-hover" style="width:100%">
				            <tr>
				                <th class="text-center">SL</th>
				                <th class="text-center">Label</th>
				                <th class="text-center">Employee</th>
				            </tr>
				            @php $i = 0; $total = 0; @endphp
				            @foreach($oprWiseCount as $opr)
				            <tr>
				            	<td class="text-center">{{ ++$i }}</td>
				                <td class="text-left">{{ $opr['label'] }}</td>
				                <td class="text-center">{{ $opr['count'] }}</td>
				                @php $total += $opr['count']; @endphp
				            </tr>
				            @endforeach
				            <tr>
				            	<td colspan="2" class="text-center">Total</td>
				            	<td class="text-center">{{ $total}}</td>
				            </tr>
				        </table>
                    </div>
                </div>  
            </div>
        </div>
    </div>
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
	$(document).on('click','.mmr-click', function(){
	    $('#mmr-modal').modal('show');
	});
</script>