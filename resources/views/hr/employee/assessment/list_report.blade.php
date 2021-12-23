<div class="panel">
	<div class="panel-body">
		<div class="report_section" id="report_section">
			@php
				$formatHead = explode('_',$format);
				if(!isset($input['export'])){
					$urldata = http_build_query($input) . "\n";
					$jsonUrl = json_encode($urldata);
				}
				
			@endphp
			
			@if(!isset($input['export']))
			<a href='{{ url("hr/employee/assessment-list-report?$urldata")}}&export=excel' target="_blank" class="btn btn-sm btn-info hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download" style="position: absolute; top: 21px; left: 65px;"><i class="fa fa-file-excel-o"></i></a>
			@endif
			<div class="top_summery_section">
				<div class="page-header">
					<div>
						<h4 style="margin:4px 10px; font-weight: bold; text-align: center;">Assessment @if($input['report_format'] == 0) Details @else Summary @endif Report </h4>
					</div>
		            @if(!isset($input['export']))
			        <div class="row w-100" style="">
			          	<div style="width:26%; padding-left:15px; padding-right:15px; float:left;">
			          		<p class="subhead-left-text"> <b>	Unit : </b>
		          				@php
		          					if(isset($input['unit']) && $input['unit'] != null){
		          						foreach($input['unit'] as $un){
		          							echo $unit[$un]['hr_unit_short_name']??'';
		          							echo ', ';
		          						}
		          					}else{
		          						echo 'ALL';
		          					}
		          				@endphp
			          		</p>
			          		<p class="subhead-left-text"> <b>	Location : </b>
		          				@php
		          					if(isset($input['location']) && $input['location'] != null){
		          						foreach($input['location'] as $lo){
		          							echo $location[$lo]['hr_location_short_name']??'';
		          							echo ', ';
		          						}
		          					}else{
		          						echo 'ALL';
		          					}
		          				@endphp
			          		</p>
			          		
			          	</div>
			          	<div style="width:10%; float:left;">
			          		<p class="subhead-left-text"> <b>	Area : </b> 
		        				@php
		        					if(isset($input['area']) && $input['area'] != null){  
		        							echo $area[$input['area']]['hr_area_name']??'';
		        					}else{
		        						echo 'ALL';
		        					}
		        				@endphp
			          		</p>
			          		<p class="subhead-left-text"> <b>	Floor : </b>
			          			@php
		        					if(isset($input['floor_id']) && $input['floor_id'] != null){  
		        							echo $floor[$input['floor_id']]['hr_floor_name']??'';
		        					}else{
		        						echo 'ALL';
		        					}
		        				@endphp
			          		</p>
			          		<p class="subhead-left-text"> <b>	Line : </b> 
			          			@php
		        					if(isset($input['line_id']) && $input['line_id'] != null){  
		        							echo $line[$input['line_id']]['hr_line_name']??'';
		        					}else{
		        						echo 'ALL';
		        					}
		        				@endphp
			          		</p>
			          	</div>
			          	<div style="width:26%; float:left;">
				            <table class="table no-border f-14" border="0" style="width:100%;margin-bottom:0;font-size:14px;text-align:left"  cellpadding="5">
					          	<tr>
					          		<td class="text-center">
					          			<p class="subhead-left-text"> <b> Start Month : </b>
						          			{{ $input['start_month'] }}
						          		</p>
						          		<p class="subhead-left-text"> <b> End Month : </b>
						          			{{ $input['end_month'] }}
						          		</p>
					          		</td>
					          	</tr>
					        </table>
			          	</div>
			          	
			          	<div style="width:21%; float:left;">
			          		<p class="subhead-left-text"> <b> Department : </b>
			          			@php
			        				if(isset($input['department']) && $input['department'] != null){  
		        							echo $department[$input['department']]['hr_department_name']??'';
		        					}else{
		        						echo 'ALL';
		        					}
		        				@endphp
			          		</p>
			          		<p class="subhead-left-text"> <b> Section : </b>
			          			@php
			        				if(isset($input['section']) && $input['section'] != null){  
		        							echo $section[$input['section']]['hr_section_name']??'';
		        					}else{
		        						echo 'ALL';
		        					}
		        				@endphp
			          		</p>
			          		<p class="subhead-left-text"> <b> Sub-section : </b> 
			          			@php
			        				if(isset($input['subSection']) && $input['subSection'] != null){  
		        							echo $subSection[$input['subSection']]['hr_subsec_name']??'';
		        					}else{
		        						echo 'ALL';
		        					}
		        				@endphp
			          		</p>
			          		
			          	</div>
			          	<div style="width:12%;  float:left;">
			          		
			          		<p class="subhead-left-text"> <b> OT/Non-OT : </b> 
			          			<span class="subhead-right-text">
			          			@php
			        				if(isset($input['otnonot']) && $input['otnonot'] != null){  
		        						if($input['otnonot'] == 1){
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
			          		
			          		<p class="subhead-left-text"> <b> Payment Type : </b> 
			          			<span class="subhead-right-text"> 
		          				@php
		        					if(isset($input['pay_status']) && $input['pay_status'] != null && $input['pay_status'] != 'all'){  
		        						echo $input['pay_status'];
		        					}else{
		        						echo 'ALL';
		        					}
		        				@endphp
			          			</span>
			          		</p>
			          		<span class="subhead-right-text"> 
		          				@if(isset($input['report_cat']) && $input['report_cat'] != '')
		        				{{ $input['report_cat'] == 1?'On Assessment':'Assessment Pending' }}	
		        				@endif
			          		</span>
			          	</div>
		          	</div>
		          	@endif
		        </div>
			</div>
			<div class="content_list_section">
				@if($input['report_format'] == 0)
					<table class="table table-bordered table-hover table-head" style="width:100%;border:0 !important;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
					@foreach($data as $group => $employees)
						<thead>
							@if(count($employees) > 0)
			                <tr>
			                	@php
									if($format == 'as_line_id'){
										$head = 'Line';
										$body = $group;
									}elseif($format == 'as_unit_id'){
										$head = 'Unit';
										$body = $unit[$group]['hr_unit_name']??'';
									}elseif($format == 'as_location'){
										$head = 'Location';
										$body = $location[$group]['hr_location_name']??'';
									}elseif($format == 'as_floor_id'){
										$head = 'Floor';
										$body = $floor[$group]['hr_floor_name']??'';
									}elseif($format == 'as_department_id'){
										$head = 'Department';
										$body = $department[$group]['hr_department_name']??'';
									}elseif($format == 'as_designation_id'){
										$head = 'Designation';
										$body = $designation[$group]['hr_designation_name']??'';
									}elseif($format == 'as_section_id'){
										$head = 'Section';
										$body = $section[$group]['hr_section_name']??'';
									}elseif($format == 'as_subsection_id'){
										$head = 'Sub Section';
										$body = $subSection[$group]['hr_subsec_name']??'N/A';
									}else{
										$head = '';
									}
								@endphp
			                	@if($head != '')
			                    <th>{{ $head }}</th>
			                    <th colspan="11">{{ $body }}</th>
			                    @endif
			                </tr>
			                @endif
			                <tr>
			                    <th rowspan="2">SL</th>
			                    <th rowspan="2">Unit</th>
			                    <th rowspan="2">Associate ID</th>
			                    <th rowspan="2">Name</th>
			                    <th rowspan="2">Gender</th>
			                    <th rowspan="2">Designation</th>
			                    <th rowspan="2">Department</th>
			                    <th rowspan="2">Section</th>
			                    <th rowspan="2">Sub Section</th>
			                    <th rowspan="2">DOJ</th>
			                    <th colspan="2" class="text-center">Last Review</th>
			                </tr>
			                <tr>
			                	<th>Time</th>
			                	<th>Grade</th>
			                </tr>
			            </thead>
			            <tbody>
				            @php $i = 0; @endphp
				            @if(count($employees) > 0)
				            @foreach($employees as $employee)

				            	<tr>
				            		<td>{{ ++$i }}</td>
				            		<td>{{ $unit[$employee->as_unit_id]['hr_unit_short_name']??'' }}</td>
					            	<td> {{ $employee->associate_id }} </td>
					            	<td> {{ $employee->as_name }} </td>
					            	<td>{{ $employee->as_gender }}</td>
					            	<td>{{ $designation[$employee->as_designation_id]['hr_designation_name']??'' }}</td>
					            	<td>{{ $department[$employee->as_department_id]['hr_department_name']??'' }}</td>
					            	<td>{{ $section[$employee->as_section_id]['hr_section_name']??'' }}</td>
					            	<td>{{ $subSection[$employee->as_subsection_id]['hr_subsec_name']??'' }}</td>
					            	<td style="white-space: nowrap;">
					            		@php
                                            $doj = date('d-M-y', strtotime($employee->as_doj));
                                        @endphp
                                        {{ $doj }}
					            	</td>
					            	<td>
                                        @if($employee->previous_assessment != null)
                                        @if($employee->previous_assessment->type == 'yearly')
                                            Yearly - {{ $employee->previous_assessment->type_category }}
                                        @elseif($employee->previous_assessment->type == 'half-year' || $employee->previous_assessment->type == 'quarter-year')
                                            {{ $employee->previous_assessment->type_category }} - {{ $employee->previous_assessment->year }}
                                        @elseif($employee->previous_assessment->type == 'range')
                                            {{ $employee->previous_assessment->start_month }} to {{ $employee->previous_assessment->end_month }}
                                        @endif
                                        @endif
                                    </td>
                                    <td>
                                        @if($employee->previous_assessment != null)
                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="{{ $employee->previous_assessment->final_comment }}">{{ $employee->previous_assessment->final_result }}</a>
                                        @endif
                                    </td>
				            	</tr>
				            	
				            @endforeach
				            @else
					            <tr>
					            	<td colspan="12" class="text-center">No Employee Found!</td>
					            </tr>
				            @endif
				            @if(!isset($input['export']))
				            <tr style="border:0 !important;"><td colspan="14" style="border: 0 !important;height: 20px;"></td> </tr>
				            @endif
			            </tbody>
					@endforeach
					</table>
				@elseif(($input['report_format'] == 1 && $format != null))
					@php
						if($format == 'as_unit_id'){
							$head = 'Unit';
						}elseif($format == 'as_location'){
							$head = 'Location';
						}elseif($format == 'as_line_id'){
							$head = 'Line';
						}elseif($format == 'as_floor_id'){
							$head = 'Floor';
						}elseif($format == 'as_department_id'){
							$head = 'Department';
						}elseif($format == 'as_designation_id'){
							$head = 'Designation';
						}elseif($format == 'as_section_id'){
							$head = 'Section';
						}elseif($format == 'as_subsection_id'){
							$head = 'Sub Section';
						}else{
							$head = '';
						}
					@endphp
					<table class="table table-bordered table-hover table-head">
						<thead>
							<tr>
								<th>SL</th>
								@if($format == 'as_floor_id')
								<th>Unit</th>
								@endif
								
								@if($format == 'as_section_id' || $format == 'as_subsection_id')
								<th>Department Name</th>
								@endif
								@if($format == 'as_subsection_id')
								<th>Section Name</th>
								@endif
								<th> {{ $head }} Name</th>
								@if($input['report_cat'] == '1' || $input['report_cat'] == '')
								<th style="text-align: center;">Assessment</th>
								@endif
								@if($input['report_cat'] == '0' || $input['report_cat'] == '')
								<th style="text-align: center;">Assessment Pending</th>
								@endif
								@if($input['report_cat'] == '')
								<th style="text-align: center;">Total</th>
								@endif
							</tr>
							
						</thead>
						<tbody>
							@php $i=0; @endphp
							@if(count($data) > 0)
							@foreach($data as $group => $employee)
							
							@php
								if($format == 'as_unit_id'){
									if($group == 145){
										$body = 'MBM + MBF + MBM 2';
									}else{
										$body = $unit[$group]['hr_unit_name']??'';
									}
									$exPar = '&selected='.($unit[$group]['hr_unit_id']??'');
								}elseif($format == 'as_line_id'){
									$body = $group;
									$exPar = '&selected='.$group;
								}elseif($format == 'as_location'){
									$body = $location[$group]['hr_location_name']??'';
									$exPar = '&selected='.($location[$group]['hr_location_name']??'');
								}elseif($format == 'as_floor_id'){
									$body = $floor[$group]['hr_floor_name']??'';
									$exPar = '&selected='.($floor[$group]['hr_floor_id']??'');
								}elseif($format == 'as_department_id'){
									$body = $department[$group]['hr_department_name']??'';
									$exPar = '&selected='.$department[$group]['hr_department_id']??'';
								}elseif($format == 'as_designation_id'){
									$body = $designation[$group]['hr_designation_name']??'';
									$exPar = '&selected='.$designation[$group]['hr_designation_id']??'';
								}elseif($format == 'as_section_id'){
									$body = $section[$group]['hr_section_name']??'';
									$exPar = '&selected='.$section[$group]['hr_section_id']??'';
								}elseif($format == 'as_subsection_id'){
								    $body = '';$exPar =''; 
								    if(isset($subSection[$group])){
									$body = $subSection[$group]['hr_subsec_name']??'';
									$exPar = '&selected='.$subSection[$group]['hr_subsec_id']??'';
									}
								}else{
									$body = 'N/A';
								}
							@endphp
							@if(!isset($input['export']))
							<tr class="cursor-pointer" onClick="selectedGroup(this.id, '{{ $body }}', {{ $jsonUrl }})" data-body="{{ $body }}" id="{{$exPar}}" data-url="{{ $jsonUrl }}" class="select-group">
							@else
							<tr>
							@endif
								<td>{{ ++$i }}</td>
								@if($format == 'as_floor_id')
								<td>
									@if($format == 'as_floor_id')
										@php $unitIdfl = $floor[$group]['hr_floor_unit_id']??''; @endphp
									@else
										@php $unitIdfl = $line[$group]['hr_line_unit_id']??''; @endphp
									@endif
									{{ $unitIdfl != ''?($unit[$unitIdfl]['hr_unit_name']??''):'' }}
								</td>
								@endif
								
								@if($format == 'as_section_id' || $format == 'as_subsection_id')
								<td>
									@php
										if($format == 'as_subsection_id'){
											$getDepar = $subSection[$group]['hr_subsec_department_id']??'';
										}else{
											$getDepar = $section[$group]['hr_section_department_id']??'';
										}
										
									@endphp
									{{ $department[$getDepar]['hr_department_name']??'' }}
								</td>
								@endif
								@if($format == 'as_subsection_id')
								<td>
									@php
										$getSec = $subSection[$group]['hr_subsec_section_id']??'';
										
									@endphp
									{{ $section[$getSec]['hr_section_name']??'' }}
								</td>
								@endif
								<td>
									{{ ($body == null)?'N/A':$body }}
								</td>
								@if($input['report_cat'] == '1' || $input['report_cat'] == '')
								<td style="text-align: center;">{{ $employee->assessmentCount }}</td>
								@endif
								@if($input['report_cat'] == '0' || $input['report_cat'] == '')
								<td style="text-align: center;">{{ $employee->pendingCount }}</td>
								@endif
								@if($input['report_cat'] == '')
								<td style="text-align: center;">{{ $employee->total }}</td>
								@endif
							</tr>
							@endforeach
							<tr style="text-align: center;">
									
							</tr>
							@else
							<tr>
				            	<td colspan="{{ $input['report_cat'] == ''?'5':'3' }}" class="text-center">No Data Found!</td>
				            </tr>
							@endif
						</tbody>
						
					</table>
				@endif
			</div>
		</div>
	</div>
</div>

