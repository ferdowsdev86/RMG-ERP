<table class="table table-bordered">
    <thead>
        <tr>
            <th>SL</th>
            <th>Leave Type</th>
            <th>Applied Date</th>
            <th>Leave From</th>
            <th>Leave To</th>
            <th>File</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody id="leaveHistory"> 
        @if(count($getLeave) > 0)
        @php $i=0; @endphp
        @foreach($getLeave as $leave)
        <tr>
            <td>{{ ++$i }}</td>
            <td>{{ $leave->leave_type }}</td>
            <td>{{ $leave->leave_applied_date }}</td>
            <td>{{ $leave->leave_from }}</td>
            <td>{{ $leave->leave_to }}</td>
            <td>
                @if($leave->leave_supporting_file)
                <a href='{{ url("$leave->leave_supporting_file") }}'><i class="fa fa-file bigger-200"></i></a>
                @else
                No File
                @endif
            </td>
            <td>
                @if($leave->leave_status == 1)
                    <span class="badge badge-pill badge-primary">Approved</span>
                @elseif($leave->leave_status == 2)
                    <span class="badge badge-pill badge-danger">Declined</span>
                @elseif($leave->leave_status == 3)
                    <span class="badge badge-pill badge-warning">Processing</span>
                @else
                    <span class="badge badge-pill badge-warning">Applied</span>
                @endif
            </td>
        </tr>
        @endforeach
        @else

        @endif
    </tbody> 
</table>