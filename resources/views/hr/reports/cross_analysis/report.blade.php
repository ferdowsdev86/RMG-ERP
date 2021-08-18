@foreach($input['category_data'] as $group)
	<div class="row">
		<div class="col-sm-6">
			<table class="table table-bordered table-hover table-head" style="width:100%;border:0 !important;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
				<thead>
	                <tr>
	                	@php
	                		$format = $input['type'];
							if($format == 'as_department_id'){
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
							}elseif($format == 'as_location'){
								$head = 'Location';
								$body = $location[$group]['hr_location_name']??'N/A';
							}elseif($format == 'as_unit_id'){
								$head = 'Unit';
								$body = $unit[$group]['hr_unit_name']??'N/A';
							}else{
								$head = '';
							}
						@endphp
	                	@if($head != '')
	                    <th colspan="2">{{ $head }}</th>
	                    <th colspan="11">{{ $body }}</th>
	                    @endif
	                </tr>
	                <tr>
	                    <th width="2%">SL</th>
	                    <th>Month</th>
	                    <th>Employee Count</th>
	                    <th class="text-right">Total Salary</th>
	                </tr>
	            </thead>
	            <tbody>
	            	@php $i=0; @endphp
	            	@foreach($getSalary as $salary)
	            		@if($group == $salary->$format)
		            	<tr>
		            		<td>{{ ++$i }}</td>
		            		<td>{{ date('Y, F', strtotime($salary->yearmonth))}}</td>
		            		<td>{{ $salary->empCount }}</td>
		            		<td class="text-right">{{ bn_money(round($salary->totalSalary,2)) }}</td>
		            	</tr>
	            		@endif
	            	@endforeach
	            </tbody>
			</table>
		</div>
		<div class="col-sm-6">
			{{-- Chart --}}
		</div>
	</div>
	<br>
@endforeach