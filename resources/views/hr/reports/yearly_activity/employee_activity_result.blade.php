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
            @if(count($getData) > 0)
                @foreach($getData as $year => $yearData)
           		<table class="table table-bordered table-hover table-head" style="text-align: center;">
           			<thead>
                        <tr>
                            <th colspan="6"> <h4 class="text-left">{{ $year }}</h4></th>
                        </tr>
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
                        @foreach($yearData as $data)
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
                            <th>{{ collect($yearData)->sum('present') }}</th>
                            <th>{{ collect($yearData)->sum('absent') }}</th>
                            <th>{{ collect($yearData)->sum('late_count') }}</th>
                            <th>{{ collect($yearData)->sum('leave') }}</th>
                            <th>{{ collect($yearData)->sum('holiday') }}</th>
                        </tr>
           			</tbody>
           		</table>
       		   @endforeach
            @else
            <h4 class="text-center red"> No Data Found!</h4>
            @endif
       	</div>
       </div>
    </div>
</div>
</div>