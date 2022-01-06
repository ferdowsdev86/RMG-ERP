<div class="panel">
	<div class="panel-body pt-1">
		@if(!isset($input['export']))
			@php
				$urldata = http_build_query($input) . "\n";
			@endphp
			<a href='{{ url("hr/reports/summary/report?$urldata&export=excel")}}' target="_blank" class="btn btn-sm btn-info hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download" style="position: absolute; top: 19px; left: 66px;"><i class="fa fa-file-excel-o"></i></a>
		@endif
		<div class="report_section" id="report_section">
			
			<div class="top_summery_section">
				
				<div class="page-header">
		            <h2 style="margin:4px 10px; font-weight: bold; text-align: center; display:none">OT Analysis @if($input['report_format'] == 0) Details @else Summary @endif Report </h2>
		            <table class="table no-border f-16">
		            	<tr>
		            		<td style="text-align: left;width: 24%; border-top:0;">
	            			@if($input['unit'] != null)
	            				Unit <b>: {{ $input['unit'] == 145?'MBM + MBF + MBM 2':$unit[$input['unit']]['hr_unit_name'] }}</b> <br>
		        			@endif
		        			@if($input['location'] != null)
		        				Location <b>: {{ $location[$input['location']]['hr_location_name'] }}</b> <br>
		        			@endif
		            		@if($input['area'] != null)
		            			Area 
		                			<b>: {{ $area[$input['area']]['hr_area_name'] }}</b> <br>
		                		@endif
		                		@if($input['department'] != null)
		                			Department 
		                			<b>: {{ $department[$input['department']]['hr_department_name'] }}</b> <br>
		                		@endif
		                		@if($input['section'] != null)
		                		Section 
		                			<b>: {{ $section[$input['section']]['hr_section_name'] }}</b>
		                		@endif
		                		@if($input['subSection'] != null)
		            			Sub-section <b>: {{ $subSection[$input['subSection']]['hr_subsec_name'] }}</b>
		            			@endif
		            		</td>
		            		<td style="text-align: center;width: 45%; border-top:0;">

		            			Date <b>: {{ $input['from_date']}} to {{ $input['to_date']}} </b> <br>
		            			@if($input['otnonot'] != null)
		                			<b> OT </b> 
		                			<b>: @if($input['otnonot'] == 0) No @else Yes @endif </b> <br>
		                		@endif
	                			Total Employee
	                			<b>: {{ $totalEmployees }}</b><br>
	                			Total OT Hour
	                			<b>: {{ $totalValue }}</b><br>
		            		</td>
		            		<td style="text-align: center;width: 25%; border-top:0;">
		            			@if(isset($input['set_ot_value']))
		                			Set OT Hour
		                			<b>: {{ $input['set_ot_value'] }}</b><br>
		                		@endif
		            			@if(isset($input['set_ot_value']) && $input['set_ot_value'] > 0)
		                		<ul class="color-bar m-0 p-0" style="">
		                			<li><span class="color-label bg-danger" data-toggle="tooltip" data-placement="top" title="" data-original-title="100% +" ></span><span class="lib-label"> {{ $setCategoryWise['bg-danger']??0 }} </span></li> 
		                			<li><span class="color-label bg-warning" data-toggle="tooltip" data-placement="top" title="" data-original-title="80% > 99%"></span><span class="lib-label"> {{ $setCategoryWise['bg-warning']??0 }} </span></li> 
		                			<li><span class="color-label bg-default" data-toggle="tooltip" data-placement="top" title="" data-original-title="0% > 79%"></span><span class="lib-label"> {{ $setCategoryWise['bg-default']??0 }} </span></li> 
		                		</ul>
		                		@endif
		            			@if($input['floor_id'] != null)
		                			Floor 
		                			<b>: {{ $floor[$input['floor_id']]['hr_floor_name'] }}</b><br>
		                		@endif
		                		@if($input['line_id'] != null)
		                		Line 
		                			<b>: {{ $line[$input['line_id']]['hr_line_name'] }}</b> <br>
		                		@endif
		                		
		                		
		            		</td>
		            	</tr>
		            	
		            </table>
		            
		        </div>
		        
			</div>
			@if($input['report_format'] == 1)
			<div class="content_list_section" id="summary_section">
				<table class="table table-bordered table-hover table-head table-responsive" border="1">
					<thead>
		                <tr>
		                    <th width="5">SL</th>
		                    <th style="width:50px;">Associate ID</th>
		                    <th style="width:70px;">Name</th>
		                    {{-- <th style="width:10%;">DOJ</th> --}}
		                    <th style="width:10%;">Designation</th>
		                    <th style="width:10%;">Department</th>
		                    <th style="width:5%;">Section</th>
		                    <th style="width:10%;">Sub Section</th>
		                    <th style="width:5%;">Floor</th>
		                    <th style="width:5%;">Line</th>
		                    <th style="width:50px;">OT Hour</th>
		                    {{-- @if($input['report_format'] == 0)
		                    @foreach($date_range as $d)
		                    <th style="width:5%;">{{ date('m/d', strtotime($d)) }}</th>
		                    @endforeach
		                    @endif --}}
		                </tr>
		            </thead>
		            <tbody>
		            @php
		             $i = 0; $month = date('Y-m',strtotime($input['from_date'])); 
		             $totalOt=0; $totalPay = 0;
		            @endphp
		            @if(count($getEmpData) > 0)
		            @foreach($getEmpData as $employee)
		            	
		            	<tr>
		            		<td>{{ ++$i }}</td>
			            	
			            	<td>
			            		@if(!isset($input['export']))
			            		<a href='{{ url("hr/operation/job_card?associate=$employee->associate_id&month_year=$month") }}' target="_blank">{{ $employee->associate_id }}</a>
			            		@else
			            		{{ $employee->associate_id }}
			            		@endif
			            	</td>
			            	<td>
			            		<b>{{ $employee->as_name }}</b>
			            	</td>
			            	{{-- <td>{{ $employee->as_doj }}</td> --}}
			            	<td>{{ $designation[$employee->as_designation_id]['hr_designation_name']??'' }}</td>
			            	<td>{{ $department[$employee->as_department_id]['hr_department_name']??'' }}</td>
			            	<td>{{ $section[$employee->as_section_id]['hr_section_name']??'' }}</td>
			            	<td>{{ $subSection[$employee->as_subsection_id]['hr_subsec_name']??'' }}</td>
			            	<td>{{ $floor[$employee->as_floor_id]['hr_floor_name']??'' }}</td>
			            	<td>{{ $line[$employee->as_line_id]['hr_line_name']??'' }}</td>
			            	
			            	<td class="{{ $employee->set_color??'' }}">
			            		@if(!isset($input['export']))
			            		{{ numberToTimeClockFormat($employee->total_ot) }}
			            		@else
			            		{{ $employee->total_ot }}
			            		@endif
			            	</td>
			            	{{-- @if($input['report_format'] == 0)
		                    @foreach($date_range as $d)
		                    <td>
		                    	@if(isset($employee->att[$d]))
		                    	
		                    	@if(!isset($input['export']))
			            		{{ numberToTimeClockFormat($employee->att[$d]) }}
			            		@else
			            		{{ $employee->att[$d] }}
			            		@endif
		                    	@else
		                    	0
		                    	@endif
		                    </td>
		                    @endforeach
		                    @endif --}}
		            	</tr>
		            @endforeach
		            	
		            @else
			            <tr>
			            	<td colspan="15" class="text-center">No OT Employee Found!</td>
			            </tr>
		            @endif
		            </tbody>
				</table>
			</div>
			@endif
			@if($input['report_format'] == 0)
			<div class="content_list_section" id="details_section">
				<table class="table table-bordered table-hover table-head table-responsive" border="1">
					<thead>
		                <tr>
		                    <th width="5">SL</th>
		                    <th style="width:50px;">Associate ID</th>
		                    <th style="width:70px;">Name</th>
		                    {{-- <th style="width:10%;">DOJ</th> --}}
		                    <th style="width:10%;">Designation</th>
		                    <th style="width:10%;">Department</th>
		                    <th style="width:5%;">Section</th>
		                    <th style="width:10%;">Sub Section</th>
		                    <th style="width:5%;">Floor</th>
		                    <th style="width:5%;">Line</th>
		                    <th style="width:50px;">OT Hour</th>
		                    @if($input['report_format'] == 0)
		                    @foreach($date_range as $d)
		                    <th style="width:5%;">{{ date('m/d', strtotime($d)) }}</th>
		                    @endforeach
		                    @endif
		                </tr>
		            </thead>
		            <tbody>
		            @php
		             $i = 0; $month = date('Y-m',strtotime($input['from_date'])); 
		             $totalOt=0; $totalPay = 0;
		            @endphp
		            @if(count($getEmpData) > 0)
		            @foreach($getEmpData as $employee)
		            	
		            	<tr>
		            		<td>{{ ++$i }}</td>
			            	
			            	<td>
			            		@if(!isset($input['export']))
			            		<a href='{{ url("hr/operation/job_card?associate=$employee->associate_id&month_year=$month") }}' target="_blank">{{ $employee->associate_id }}</a>
			            		@else
			            		{{ $employee->associate_id }}
			            		@endif
			            	</td>
			            	<td>
			            		<b>{{ $employee->as_name }}</b>
			            	</td>
			            	{{-- <td>{{ $employee->as_doj }}</td> --}}
			            	<td>{{ $designation[$employee->as_designation_id]['hr_designation_name']??'' }}</td>
			            	<td>{{ $department[$employee->as_department_id]['hr_department_name']??'' }}</td>
			            	<td>{{ $section[$employee->as_section_id]['hr_section_name']??'' }}</td>
			            	<td>{{ $subSection[$employee->as_subsection_id]['hr_subsec_name']??'' }}</td>
			            	<td>{{ $floor[$employee->as_floor_id]['hr_floor_name']??'' }}</td>
			            	<td>{{ $line[$employee->as_line_id]['hr_line_name']??'' }}</td>
			            	
			            	<td class="{{ $employee->set_color??'' }}">{{ numberToTimeClockFormat($employee->total_ot) }}</td>
			            	
	                    	@if($input['report_format'] == 0)
		                    @foreach($date_range as $d)
		                    <td>
		                    	@if(isset($employee->att[$d]))
		                    	
		                    	@if(!isset($input['export']))
			            		{{ numberToTimeClockFormat($employee->att[$d]) }}
			            		@else
			            		{{ $employee->att[$d] }}
			            		@endif
		                    	@else
		                    	0
		                    	@endif
		                    </td>
		                    @endforeach
		                    @endif
		            	</tr>
		            @endforeach
		            	
		            @else
			            <tr>
			            	<td colspan="15" class="text-center">No OT Employee Found!</td>
			            </tr>
		            @endif
		            </tbody>
				</table>
			</div>
			@endif
		</div>

	</div>
</div>
