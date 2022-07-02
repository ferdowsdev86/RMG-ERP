<div class="panel">
<div class="panel-body">
	<div class="inner_body_content">
       <div class="body_top_section">
       		<h2 class="text-center ">Employee Activity Report</h2>
       		<h4 class="text-center "><strong>Name </strong>: {{ $employee->as_name }}</b></h4>
       		<h4 class="text-center "><strong>ID </strong>: {{ $employee->associate_id }}</h4>
       		<h4 class="text-center "><strong>Designation </strong>: {{ $employee->designation['hr_designation_name'] }}</h4>
       </div>
       <div class="body_content_section">
       	<div class="body_section" id="">
            
       		<table class="table table-bordered table-hover table-head" style="text-align: center;">
       			<thead>
                    
       				<tr>
       					<th style="text-align: left;">Month, Year</th>
       					<th>Present</th>
                        <th>Absent</th>
       					<th>Late</th>
       					<th>Leave</th>
       					<th>Holiday</th>
       				</tr>
       			</thead>
       			<tbody>
                    @if(count($getData) > 0)
                    @foreach($getData as  $data)
					<tr>
						<td style="text-align: left;">{{ date("F, Y", strtotime($data->month_year)) }}</td>
						<td>{{ $data->present }}</td>
                        <td>{{ $data->absent }}</td>
						<td>{{ $data->late_count }}</td>
						<td>{{ $data->leave }}</td>
						<td>{{ $data->holiday }}</td>
					</tr>
					@endforeach
                    <tr>
                        <th style="text-align: left;">Total</th>
                        <th>{{ collect($getData)->sum('present') }}</th>
                        <th>{{ collect($getData)->sum('absent') }}</th>
                        <th>{{ collect($getData)->sum('late_count') }}</th>
                        <th>{{ collect($getData)->sum('leave') }}</th>
                        <th>{{ collect($getData)->sum('holiday') }}</th>
                    </tr>
                    @else
                    <tr>
                        <td colspan="6"><h4 class="text-center red"> No Data Found!</h4></td>
                    </tr>
                    
                    @endif
       			</tbody>
       		</table>
       		   
       	</div>
       </div>
    </div>
</div>
</div>