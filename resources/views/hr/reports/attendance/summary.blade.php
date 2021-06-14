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
<div class="attendance-content"> 
	<style type="text/css">
		.center{text-align: center!important;}
		.dept-title{
			text-align: center;
    		background: #ceebee;
    		font-weight: bold;
		}
		.bg-shadow{background: #fcece2;}
		.table th, .table td {padding: 2px 5px;}
		.text-right{text-align:right;}
		.text-center{text-align:center;}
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
	</style>
	<div style="text-align: center;margin-bottom: 10px;">
		<h4>Attendance Summary Report</h4>
		<p> <b>	Unit : </b> 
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
    		</p>
	</div>
	<div class="row w-100" style="">
    	<div style="width:33%; padding-left:15px; padding-right:15px; float:left;">
    		<p> <b class="subhead-left-text">	Date : </b>
    			<b class="subhead-right-text"> {{date('d M, Y', strtotime($date))}}</b>
    		</p>
    		
    		<p> <b class="subhead-left-text">	Location : </b> <span class="subhead-right-text">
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
    		<p><b class="subhead-left-text"> Shift : </b>
    			<span class="subhead-right-text">{{ implode(", ",$runningShift) }}</span>
    	</div>
    	<div style="width:33%; float:left;">
    		<p> <b class="subhead-left-text"> OT/Non-OT : </b><span class="subhead-right-text">
    			@php
    					if($request['otnonot'] != null){  
    						if($request['otnonot'] == 1){
    							echo 'OT';
    						}else{
    							echo 'Non-OT';
    						}
    					}else{
    						echo 'ALL';
    					}
    				@endphp
    			</span>
    		</p>
    		
    		<p> <b class="subhead-left-text">	Floor : </b><span class="subhead-right-text">
    			@php
    					if($request['floor_id'] != null){  
    						echo $floor[$request['floor_id']]['hr_floor_name']??'';
    					}else{
    						echo 'ALL';
    					}
    				@endphp
    			</span>
    		</p>
    		<p> <b class="subhead-left-text">	Line : </b><span class="subhead-right-text"> 
    			@php
    					if($request['line_id'] != null){  
    							echo $line[$request['line_id']]['hr_line_name']??'';
    					}else{
    						echo 'ALL';
    					}
    				@endphp
    			</span>
    		</p>
    	</div>
    	
    	<div style="width:33%; float:left;">
    		<p> <b class="subhead-left-text">	Area : </b><span class="subhead-right-text"> 
    				@php
    					if($request['area'] != null){  
    							echo $libArea[$request['area']]['hr_area_name']??'';
    					}else{
    						echo 'ALL';
    					}
    				@endphp
    			</span>
    		</p>
    		<p> <b class="subhead-left-text"> Department : </b><span class="subhead-right-text">
    			@php
    					if($request['department'] != null){  
    							echo $libDepartment[$request['department']]['hr_department_name']??'';
    					}else{
    						echo 'ALL';
    					}
    				@endphp
    			</span>
    		</p>
    		<p> <b class="subhead-left-text"> Section : </b><span class="subhead-right-text">
    			@php
    					if($request['section'] != null){  
    							echo $libSection[$request['section']]['hr_section_name']??'';
    					}else{
    						echo 'ALL';
    					}
    				@endphp
    			</span>
    		</p>
    		<p> <b class="subhead-left-text"> Sub-section : </b><span class="subhead-right-text"> 
    			@php
    					if($request['subSection'] != null){  
    							echo $libSubSection[$request['subSection']]['hr_subsec_name']??'';
    					}else{
    						echo 'ALL';
    					}
    				@endphp
    			</span>
    		</p>
    		
    	</div>
    </div>

	@if($date == date('Y-m-d'))
		<small style="color: #000;margin-top:5px;">Attendance report generated till {{date('d F, Y h:i A')}} </small>
	@endif
	
@foreach($attDetails as $key => $ot)
	<h3 class="tag-title"><strong>@if($key == 1) OT @else NonOT @endif Holder </strong></h3>
	<div class="ot-content">
		<table class="table table-bordered" style="border:0;">
				
			@foreach($ot as $key1 => $area)
				
				<thead>
					<tr style="border: 0;">
						<td style="border: 0" colspan="9"><i class="fa fa-building"></i> <strong> {{$libArea[$key1]['hr_area_name']??''}}</strong></td>
					</tr>
					<tr>
						<th>Section</th>
						<th>Subsection</th>
						<th class="center">Total Enrolled</th>
						<th class="center">Current Enrolled</th>
						<th class="center">Present</th>
						<th class="center">Absent</th>
						<th class="center">Holiday</th>
						<th class="center">Leave</th>
						<th class="center">Absent (%)</th>
					</tr>
				</thead>
				@foreach($area as $key2 => $department)
					<tr>
						<td colspan="9" class="dept-title"> {{$libDepartment[$key2]['hr_department_name']??''}}</td>
					</tr>
					@foreach($department as $key3 => $section)
						<tr>
							<td rowspan="{{count($section) + 1}}"> 
								{{$libSection[$key3]['hr_section_name']??''}}
							</td>
						</tr>

						@foreach($section as $key4 => $subsection)
						<tr class="subsection-row">
							@php 
								$ct = $subsection->t - $subsection->u;
								$per = round(($subsection->a/($ct == 0?1:$ct))*100,2);
							@endphp
							<td>{{$libSubSection[$key4]['hr_subsec_name']??''}}</td>
							<td class="center">{{$subsection->t}}</td>
							<td class="center">{{$ct}}</td>
							<td class="center">{{$subsection->p}}</td>
							<td class="center">{{$subsection->a}}</td>
							<td class="center">{{$subsection->h}}</td>
							<td class="center">{{$subsection->l}}</td>

							<td class="center @if($per > 80)bg-danger @elseif($per > 50)bg-warning @elseif($per > 0)bg-shadow @endif ">
								{{$per}}
							</td>
						</tr>
						@endforeach
						@if(count($section) > 1)
						
						@endif
					@endforeach
				@endforeach
			@endforeach
		</table>
	</div>
@endforeach
</div>