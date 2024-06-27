<button type="button" onClick="printDiv('DivIdToPrint')" class="btn view list_view no-padding" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Leave form">
   <i class="fa fa-print"></i>
</button>
<div id="DivIdToPrint" style="padding: 0px 96px; ">
	<style type="text/css">
        .page-break{
            page-break-after: always;
        }
        .page-break p{
            line-height: 16px;
        }
        .page-break b{
            line-height: 16px;
        }
        @page
        {
            size: auto;   /* auto is the initial value */

            /* this affects the margin in the printer settings */
            margin: 25mm 25mm 25mm 25mm;
        }
        @media print {
            .pagebreak { page-break-before: always; } /* page-break-after works, as well */
        }

    </style>
    <div style="text-align: center; margin-top: -5px">
        <span style="font-size: 1.5em; font-weight: bolder">{{$unit[$employee->as_unit_id]['hr_unit_name']}}</span>
        <hr>
        <span style="font-size: 1.17em; font-weight: bolder">Leave Form</span>
        <hr>
    </div>
    <div>
    	@php
			$diff_in_days = \Carbon\Carbon::parse($leave->leave_from)->diffInDays($leave->leave_to)+1;
    	@endphp
        <p>Application Submission Date: {{ date('Y-m-d H:i', strtotime($leave->created_at)) }}</p>
        <div>
            <div style="width: 50%; float: left;">
                <h4>Personal Details</h4>
                <table style="text-align: left;">
                    <tbody>
                    <tr>
                        <th>Name</th>
                        <td>: {{$employee->as_name}}</td>
                    </tr>
                    <tr>
                        <th>Designation</th>
                        <td>: {{$designation[$employee->as_designation_id]['hr_designation_name'] }}</td>
                    </tr>
                    <tr>
                        <th>Card No</th>
                        <td>:  {{$employee->associate_id}}</td>
                    </tr>
                    <tr>
                        <th>Department </th>
                        <td>: {{$department[$employee->as_department_id]['hr_department_name'] }}</td>
                    </tr>
                    <tr>
                        <th>Unit</th>
                        <td>: {{$unit[$employee->as_unit_id]['hr_unit_name']}}</td>
                    </tr>
                    <tr>
                        <th>Date of Joining</th>
                        <td>: {{ date('d-m-Y', strtotime($employee->as_doj)) }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div style="float: right; width: 32%;">
                <h4>Application Leave Details</h4>
                <table style="text-align: left;">
                    <tbody>
	                    <tr>
	                        <th>Leave From</th>
	                        <td>: {{ date('Y-m-d', strtotime($leave->leave_from)) }}</td>
	                    </tr>
	                    <tr>
	                        <th>Leave To</th>
	                        <td>: {{ date('Y-m-d', strtotime($leave->leave_to)) }}</td>
	                    </tr>
	                    <tr>
	                        <th>No Of Days</th>
	                        <td>: {{ $diff_in_days }} </td>
	                    </tr>
	                    <tr>
	                        <th>Leave Type</th>
	                        <td>: {{ $leave->leave_type }} </td>
	                    </tr>
	                    <tr>
	                        <th>Reason of Leave</th>
	                        <td>: {{ $leave->leave_comment }}</td>
	                    </tr>
	                    <tr>
	                        <th>Resume Duty On</th>
	                        <td>: </td>
	                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div style="clear: both;"></div>
	<div style="margin-top: 10px">
	    <div style="margin-top: 20px">
	        <hr>
	        <p style="margin-top: 10px">Application can be given a leave of total {{ $diff_in_days }} From {{ date('Y-m-d', strtotime($leave->leave_from)) }} <b>To</b> {{ date('Y-m-d', strtotime($leave->leave_to)) }}</p>
	    </div>
	    <div style="margin-top: 40px;">
	        <div style="float: left; width:40%">
	        	<h4>Authorized By</h4>
	            <p style="text-align: left">-------------------------------------- <br> </p>
	            @foreach($leaveApproval as $app)
               	<table style="text-align: left;">
                    <tbody>
                    	<tr>
	                        <th>Unit</th>
	                        <td>: {{$unit[$employee->as_unit_id]['hr_unit_name']}}</td>
	                    </tr>
	                    <tr>
	                        <th>Name</th>
	                        <td>: {{ $app->userfrom->as_name }}</td>
	                    </tr>
	                    <tr>
	                        <th>Designation</th>
	                        <td>: {{ $designation[$app->userfrom->as_designation_id]['hr_designation_name'] }}</td>
	                    </tr>
	                    <tr>
	                        <th>Card No</th>
	                        <td>:  {{ $app->userfrom->associate_id }}</td>
	                    </tr>
	                    <tr>
	                        <th>Department </th>
	                        <td>: {{ $department[$app->userfrom->as_department_id]['hr_department_name'] }}</td>
	                    </tr>
	                    
	                    <tr>
	                        <th>Date of Joining</th>
	                        <td>: {{ date('d-m-Y', strtotime($app->userfrom->as_doj)) }}</td>
	                    </tr>
	                    <tr>
	                        <th>Approve At</th>
	                        <td>: {{ date('d-m-Y H:i', strtotime($app->userfrom->updated_at)) }}</td>
	                    </tr>
                    </tbody>
                </table>
               	@endforeach
	        </div>
	        <div style="width:23%; float: left; display: inline; margin-top:30px;">
	        	<img style="width: 100px;" src='{{asset("assets/images/approved.png")}}'>
	        </div>
	        <div style="float: left; width:35%">
	            <h4>Acknowledge By</h4>
	            <p style="text-align: left">-------------------------------------- <br> </p>
	            <table style="text-align: left;">
	            	@php
	            		$approvedBy = $leave->approval_by;
	            	@endphp
                    <tbody>
                    	<tr>
	                        <th>Unit</th>
	                        <td>: {{$unit[$approvedBy->as_unit_id]['hr_unit_name']??''}}</td>
	                    </tr>
	                    <tr>
	                        <th>Name</th>
	                        <td>: {{ $approvedBy->as_name }}</td>
	                    </tr>
	                    <tr>
	                        <th>Designation</th>
	                        <td>: {{ $designation[$approvedBy->as_designation_id]['hr_designation_name']??'' }}</td>
	                    </tr>
	                    <tr>
	                        <th>Card No</th>
	                        <td>:  {{ $approvedBy->associate_id }}</td>
	                    </tr>
	                    <tr>
	                        <th>Department </th>
	                        <td>: {{ $department[$approvedBy->as_department_id]['hr_department_name']??'' }}</td>
	                    </tr>
	                    
	                    <tr>
	                        <th>Date of Joining</th>
	                        <td>: {{ date('d-m-Y', strtotime($approvedBy->as_doj)) }}</td>
	                    </tr>
	                    <tr>
	                        <th>Approve At</th>
	                        <td>: {{ date('d-m-Y H:i', strtotime($leave->updated_at)) }}</td>
	                    </tr>
                    </tbody>
                </table>
	        </div>
	        
	        
	    </div>
	</div>
    

</div>
