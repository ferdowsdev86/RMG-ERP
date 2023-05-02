<table class="table table-striped table-bordered">
	<tr>
		<th>SL</th>
		<th>ERP ID</th>
		<th>Name</th>
		<th>Department</th>
		<th>Section</th>
		<th>Date</th>
		<th>Shift Start</th>
		<th>Shift End</th>
		<th>Break Minute</th>
		<th>In Time</th>
		<th>Out Time</th>
		<th>OT</th>
	</tr>
	@php $i=0; @endphp
	@foreach($res as $value)
	<tr>
		<td>{{ ++$i }}</td>
		<td>{{ $value['erp_id'] }}</td>
		<td>{{ $value['name'] }}</td>
		<td>{{ $value['department'] }}</td>
		<td>{{ $value['section'] }}</td>
		<td>{{ $value['in_date'] }}</td>
		<td>{{ $value['shift_start'] }}</td>
		<td>{{ $value['shift_end'] }}</td>
		<td>{{ $value['break_minute'] }}</td>
		<td>{{ $value['in_time'] }}</td>
		<td>{{ $value['out_time'] }}</td>
		<td>{{ $value['ot'] }}</td>
	</tr>
	@endforeach
</table>