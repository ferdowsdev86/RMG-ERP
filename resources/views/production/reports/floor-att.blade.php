<div class="row">
	<div class="col-md-4 col-sm-12">
		<!-- @if(count($data['group_emp']) == 0)
			&nbsp;
		@endif
		@foreach($data['group_emp'] as $key => $gemp)
			<p style="cursor: pointer;" class="text-primary">{{$key}}({{$gemp}}), &nbsp; </p>
		@endforeach -->
		<table class="w-100">
			<tr>
				<td style="border-right: 1px solid #ccc;"><span style="cursor: pointer;" class="text-primary">OPERATOR: ({{ $data['group_emp']['OPERATOR']??0 }}) &nbsp; &nbsp; </span></td>
				<td style="padding-left: 10px;"><span style="cursor: pointer;" class="text-primary">IRONMAN: ({{ $data['group_emp']['IRONMAN']??0 }})  &nbsp; &nbsp; </span></td>
			</tr>
			<tr>
				<td style="border-right: 1px solid #ccc;"><span style="cursor: pointer;" class="text-primary">HELPER: ({{ $data['group_emp']['HELPER']??0 }}) &nbsp; &nbsp; </span></td>
				<td style="padding-left: 10px;"><span style="cursor: pointer;" class="text-primary">OTHERS: ({{ $data['group_emp']['OTHERS']??0 }}) &nbsp; &nbsp; </span></td>
			</tr>
		</table>
	</div>
	<div class="col-md-4 col-sm-12 attn-title">
		<h4 style="font-weight: bold; text-align: center;">Floor Attendance Report</h4>
		<h4 style="font-weight: bold; text-align: center;">Date: {{ $data['request']['in_date'] }}</h4>
		<!-- <h4 style="font-weight: bold; text-align: center;">Total Employee: {{ $data['total_emp'] }}</h4> -->
	</div>
	<div class="col-md-4 col-sm-12">
		<h4><b style="font-weight: bold; text-align: center;">Total Employee: {{ $data['total_emp'] }}</b></h4>
		<h4><b>Total Working Hours: 
			<a class="" data-toggle="tooltip" data-placement="top" title="" data-original-title="OPERATOR + IRONMAN + HELPER">{{ $data['totalOperatorHours'] }}</a> + <a class="" data-toggle="tooltip" data-placement="top" title="" data-original-title="OTHERS">{{ $data['totalOtherHours']}}</a> = {{ $data['totalHours'] }}</b> </h4>
	</div>
</div>
<div class="table-responsive mt-2">
    <table class="table table-bordered table-hover table-head" style="width:100%;border:0 !important;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
		<thead>
			<tr>
				<th width="2%">Sl</th>
				<th>Photo</th>
				<th width="10%">Associate ID</th>
				<th width="16%">Name & Phone</th>
				<th width="10%">Designation</th>
				<th width="9%">Department</th>
				<th width="9%">Section</th>
				<!-- <th width="9%">Sub Section</th> -->
				<th width="7%">Hr Floor</th>
				<th width="7%">Hr Line</th>
				<th width="8%">Att Line</th>
				<th width="8%">In Time</th>
				<th width="8%">Out Time</th>
				<th width="8%">Hours</th>
			</tr>
		</thead>
		<tbody>
			@php $i = 0; @endphp
			@foreach($data['attData'] as $group => $employee)
			@php
				$designationName = $data['designation'][$employee->as_designation_id]['hr_designation_name']??'';
			@endphp
			<tr>
				<td>{{ ++$i }}</td>
				<td><img src="{{ emp_profile_picture($employee) }}" class='small-image min-img-file'></td>
				<td>
					<a class="" data-name="{{ $employee->as_name }}" data-associate="{{ $employee->associate_id }}" data-toggle="tooltip" data-placement="top" title="" data-original-title="Job Card">{{ $employee->associate_id }}</a>
				</td>
				<td>
					<b>{{ $employee->as_name }}</b>
					<p>{{ $employee->as_contact }}</p>
				</td>
				<td>{{ $data['designation'][$employee->as_designation_id]['hr_designation_name']??'' }}</td>
				<td>{{ $data['department'][$employee->as_department_id]['hr_department_name']??'' }}</td>
				<td>{{ $data['section'][$employee->as_section_id]['hr_section_name']??'' }}</td>
				<!-- <td>{{ $data['subSection'][$employee->as_subsection_id]['hr_subsec_name']??'' }}</td> -->
				<td>{{ $data['floor'][$employee->as_floor_id]['hr_floor_name']??'' }}</td>
				<td>{{ $data['line'][$employee->as_line_id]['hr_line_name']??'' }}</td>
				<td>{{ $data['line'][$employee->line_id]['hr_line_name']??'' }}</td>
				<td>{{ $employee->in_time != ''?date('H:i', strtotime($employee->in_time)):'' }}</td>
				<td>
					@if($employee->out_time != '')
					@php
						$inTime = date('Y-m-d H:i:s',strtotime('+2 minutes', strtotime($employee->in_time)));
						if($employee->out_time > $inTime){
							echo date('H:i', strtotime($employee->out_time));
						}
					@endphp
					@endif
				</td>
				<td>{{ numberToTimeClockFormat($employee->hours) }}</td>
			</tr>
			@endforeach
			@if(count($data['attData']) == 0)
			<tr>
				<td colspan="13" class="text-center"> No data found! </td>
			</tr>
			@endif
		</tbody>
	</table>
</div>
				