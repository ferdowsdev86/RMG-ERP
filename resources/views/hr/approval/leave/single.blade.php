<div class="row">
	<div class="col-6 p-0" style="border-right:1px solid #ccc;">
		<div class="leave-balance" style="">
			<div class="panel">
				<div class="panel-heading text-center pt-1 pb-1">
					<h5>Leave history</h5>
				</div>
				<div class="panel-body pb-0">
			        @include('hr.timeattendance.leave.leave-balance-table')
				</div>
			</div>
		</div>

		{!! $jobCard !!}
	</div>
	<div class="col-6">
		<div class="section">
			

			@if($page_type == 'acknowledge')
			<div class="leave-person">
				<div class="panel">
					<div class="panel-heading">
						<h4>Authorized </h4>
					</div>
					<div class="panel-body pb-0">
				        <div class="audit-stauts-de">
              
			               <ul id="top-tab-list" class="p-0 m-0">
			               		@foreach($getApproval as $app)
				               	<li class="w-50" id="account" style="float:left">
				               		<a class="tab-link-inline iq-bg-primary pb-0" data-toggle="tooltip" title="" data-original-title="">
				               			<span>
				               				<i class="las la-fingerprint"></i>
				               			</span>
				               			<span class="text-right" style="top: -13px; position: relative;">
				               				<span class="f-12">{{ $app->userfrom->as_name }} </span>
					               			<br>
					               			<span class="f-12" style="margin-left: 27%;">{{ $designation[$app->userfrom->as_designation_id]['hr_designation_name'] }} - {{ $department[$app->userfrom->as_department_id]['hr_department_name'] }} </span>
				               			</span>
				               		</a>
				               	</li>
				               	@endforeach
			                </ul>
			            </div>
					</div>
				</div>
			</div>
			@endif
			@if($page_type != 'acknowledge')
			@php
				$diff_in_days = \Carbon\Carbon::parse($getApproval->start_date)->diffInDays($getApproval->end_date)+1;
				$diffIn = count(json_decode($getApproval->properties))??1;
				$dear = 'Sir/Madam';
				$to = ''; $toDesignation = ''; $toDepartment = ''; $toUnit = '';
				if(isset(auth()->user()->employee)){
					$adminEmp = auth()->user()->employee;
					if($adminEmp->as_gender == 'Male'){
						$dear = 'Sir';
					}else{
						$dear = 'Madam';
					}
					$toName = $adminEmp->as_name;
					$toDesignation = $designation[$adminEmp->as_designation_id]['hr_designation_name']??'';
					$toDepartment = $department[$adminEmp->as_department_id]['hr_department_name']??'';
					$toUnit = $result['unit'][$adminEmp->as_unit_id]['hr_unit_name']??'';
				}

	    	@endphp
			<div class="panel requesting-section">
				<div class="panel-body">
					<p>To,</p>
					<p>{{ $toName }}</p>
					<p>The {{ $toDesignation }}</p>
					<p>{{ $toUnit }}</p>
					
					<p style="margin: 7px 0;"><b>Subject : Leave Application for {{ $getApproval->type }}</b></p>
					
					<p>Dear {{ $dear }},</p>
					
					<p>I humbly request you to grant me the leave applied for <b>{{ $diffIn }}</b> @if($diffIn > 1) day’s @else day @endif from <b><br>{{ date('Y-m-d', strtotime($getApproval->start_date)) }}</b> to <b>{{ date('Y-m-d', strtotime($getApproval->end_date)) }}</b> @if($getApproval->comment != null && $getApproval->comment != '')because of {{ $getApproval->comment }} issue @endif </p>
					<p>Please grant my leave request. I will be obliged if you accept my leave application.</p>
					<span>&nbsp;</span>
					<p>Yours sincerely,</p>
					<p></p>
					@php
						$info = $result['info'];
						$departmentId = $result['section'][$info['as_section_id']]['hr_section_department_id']??'';
					@endphp
					<p>{{ $info['as_name'] }}</p>
					<p>{{ $designation[$info['as_designation_id']]['hr_designation_name']??'' }} - {{ $department[$departmentId]['hr_department_name']??'' }}</p>
					<p>{{ $result['unit'][$info['as_unit_id']]['hr_unit_name']??'' }}</p>
				</div>
			</div>
			@else
			<div class="leave-process">
				<div class="panel">
					<div class="panel-heading">
						<h4>Application details</h4>
					</div>
					<div class="panel-body">
				        <table border="0" style="width: 100%;">
				        	@if($page_type == 'acknowledge')
				            <tr>
				                <td style="width: 25%;">Leave Applied Date </td>
				                <td><b>: {{ date('Y-m-d H:i', strtotime($getLeave->created_at)) }}</b> </td>
				            </tr>

				            <tr>
				                <td style="width: 25%;">Leave Type </td>
				                <td><b>: {{ $getLeave->leave_type }}</b> </td>
				            </tr>
				            <tr>
				                <td style="width: 25%;">Leave Start Date</td>
				                <td><b>: {{ date('Y-m-d', strtotime($getLeave->leave_from)) }}</b> </td>
				            </tr>
				            <tr>
				                <td style="width: 25%;">Leave End Date</td>
				                <td><b>: {{ date('Y-m-d', strtotime($getLeave->leave_to)) }}</b> </td>
				            </tr>
				            <tr>
				                <td style="width: 25%;">Leave description</td>
				                <td><b>: {{ $getLeave->leave_comment }}</b> </td>
				            </tr>
				            @else
				            <tr>
				                <td style="width: 25%;">Leave Type </td>
				                <td><b>: {{ $getApproval->type }}</b> </td>
				            </tr>
				            <tr>
				                <td style="width: 25%;">Leave Start Date</td>
				                <td><b>: {{ date('Y-m-d', strtotime($getApproval->start_date)) }}</b> </td>
				            </tr>
				            <tr>
				                <td style="width: 25%;">Leave End Date</td>
				                <td><b>: {{ date('Y-m-d', strtotime($getApproval->end_date)) }}</b> </td>
				            </tr>
				            <tr>
				                <td style="width: 25%;">Leave description</td>
				                <td><b>: {{ $getApproval->comment }}</b> </td>
				            </tr>

				            @endif
				            
				        </table>
					</div>
				</div>
			</div>
			@endif
			<div>
				@if($page_type == 'acknowledge')
				<a class="btn btn-sm btn-outline-success" href='{{ url("hr/timeattendance/leave_data/$getLeave->id/1") }}' onclick='return confirm("Are you sure you want to Approved this Leave?");'><i class="fa fa-check"></i> Acknowledge </a> 

				<a class="btn btn-sm btn-outline-danger" href='{{ url("hr/timeattendance/leave_data/$getLeave->id/2") }}' onclick='return confirm("Are you sure you want to Declined this Leave?");'><i class="fa fa-close"></i> Decline </a>

				@else
				<button type="button" class="btn btn-outline-primary audit-pass" data-status="1" data-ids="{{ $getApproval->as_id}}" data-id="{{ $getApproval->id}}" data-eaids="{{ $getApproval->associate_id }}" data-type="approval" data-toggle="tooltip" data-placement="top" title="" data-original-title=''><i class="las la-check"></i> Approve</button>
                <button type="button" class="btn btn-outline-danger audit-fail" data-status="1" data-ids="{{ $getApproval->as_id}}" data-id="{{ $getApproval->id}}" data-eaids="{{ $getApproval->associate_id }}" data-type="reject" data-toggle="tooltip" data-placement="top" title="" data-original-title=''><i class="las la-times"></i> Reject</button>
				@endif
			</div>
		</div>
	</div>
</div>