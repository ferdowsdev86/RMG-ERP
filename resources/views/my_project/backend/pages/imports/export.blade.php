<table>
	<thead>
		<tr>
			<th>phases</th>
			<th>phases_weight</th>
			<th>milestones</th>
			<th>milestones_weight</th>
			<th>milestones_start_date</th>
			<th>milestones_end_date</th>
			<th>lead_department</th>
			<th>task_details</th>
			<th>start_date</th>
			<th>end_date</th>
			<th>task_weight</th>
			<th>assign_to</th>
			<th>task_department</th>
		</tr>
	</thead>
	<tbody>
		@php
			$psl = 0;
			$msl = 0;
			$tsl = 0;
		@endphp
		@if($project->deliverables->count() > 0)
		@foreach($project->deliverables as $d_key => $deliverable)
			@php
				$sd_rowspan = 0;
				$d_task_count = \App\Models\MyProject\ProjectTask::whereHas('subDeliverable', function($query) use($deliverable){
					return $query->where('deliverable_id', $deliverable->id);
				})->count();
				$sd_no_task = \App\Models\MyProject\SubDeliverables::doesntHave('projectTasks')->where('deliverable_id', $deliverable->id)->count();
				$psl++;
			@endphp
			@if($deliverable->subDeliverables->count() > 0)
				@foreach($deliverable->subDeliverables as $sd_key => $subDeliverable)
				@php
					$msl++;
				@endphp
					@if($subDeliverable->projectTasks->count() > 0)
						@php
							$sd_rowspan++;
						@endphp
						@foreach($subDeliverable->projectTasks as $t_key => $task)
						@php
							$sd_task_count = $subDeliverable->projectTasks->count();
							$tsl++;
						@endphp
							<tr>
								@if($t_key == 0)

								@if($sd_rowspan == 1)
									<td rowspan="{{ $d_task_count+$sd_no_task }}" style="vertical-align: middle !important">
										[P{{ $psl }}] {{ $deliverable->name }}
									</td>
									<td rowspan="{{ $d_task_count+$sd_no_task }}" style="vertical-align: middle !important">{{ $deliverable->weightage }}</td>
								@endif

								<td rowspan="{{ $sd_task_count }}" style="vertical-align: middle !important">
									[M{{ $msl }}] {{ $subDeliverable->name }}
								</td>
								<td rowspan="{{ $sd_task_count }}" style="vertical-align: middle !important">{{ $subDeliverable->weightage }}</td>
								<td rowspan="{{ $sd_task_count }}" style="vertical-align: middle !important">{{ date('Y-m-d', strtotime($subDeliverable->start_at)) }}</td>
								<td rowspan="{{ $sd_task_count }}" style="vertical-align: middle !important">{{ date('Y-m-d', strtotime($subDeliverable->end_at)) }}</td>
								<td rowspan="{{ $sd_task_count }}" style="vertical-align: middle !important">{{ $subDeliverable->departments->pluck('hr_department_id')->implode(',') }}</td>
								@endif

								<td>[T{{ $tsl }}] {{ $task->name }}</td>
								<td>{{ date('Y-m-d', strtotime($task->initiate_time_line)) }}</td>
								<td>{{ date('Y-m-d', strtotime($task->end_time_line)) }}</td>
								<td>{{ $task->weightage }}</td>
								<td>{{ isset($task->user->email) ? $task->user->email : '' }}</td>
								<td>{{ $task->departments->pluck('hr_department_id')->implode(',') }}</td>
							</tr>
						@endforeach
					@else
						@php
							$sd_rowspan++;
						@endphp
						<tr>
							@if($sd_rowspan == 1)
							<td rowspan="{{ $d_task_count+$sd_no_task }}" style="vertical-align: middle !important">
								[P{{ $psl }}] {{ $deliverable->name }}
							</td>
							<td rowspan="{{ $d_task_count+$sd_no_task }}" style="vertical-align: middle !important">{{ $deliverable->weightage }}</td>
							@endif

							<td>[M{{ $msl }}] {{ $subDeliverable->name }}</td>
							<td>{{ $subDeliverable->weightage }}</td>
							<td>{{ date('Y-m-d', strtotime($subDeliverable->start_at)) }}</td>
							<td>{{ date('Y-m-d', strtotime($subDeliverable->end_at)) }}</td>
							<td>{{ $subDeliverable->departments->pluck('hr_department_id')->implode(',') }}</td>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
						</tr>
					@endif
				@endforeach
			@else
				<tr>
					<td>[P{{ $psl }}] {{ $deliverable->name }}</td>
					<td>{{ $deliverable->weightage }}</td>
					<td></td>
					<td></td>
					<td></td>
					<td></td>
					<td></td>
					<td></td>
					<td></td>
					<td></td>
					<td></td>
					<td></td>
					<td></td>
				</tr>
			@endif
		@endforeach
		@endif
	</tbody>
</table>