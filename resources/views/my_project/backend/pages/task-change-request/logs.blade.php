<hr class="pt-0 mt-0">
<table class="table table-bordered table-striped">
    <thead>
        <tr class="text-center">
           <th style="width: 5%">#</th>
           <th style="width: 32.5%">Task Name</th>
           <th style="width: 10%">Start Date</th>
           <th style="width: 10%">End Date</th>
           <th style="width: 12.5%">Weightage (%)</th>
           <th style="width: 10%">Budget</th>
           <th style="width: 10%">Status</th>
           <th style="width: 10%">Actions</th>
       </tr>
   </thead>
   <tbody>
    @if(isset($task->changes[0]))
    @foreach($task->changes as $key => $change)
    <tr>
        <td class="text-center">{{ $key+1 }}</td>
        <td>
            {{ $change->name }}
        </td>
        <td class="text-center">
            {{ strtotime($change->initiate_time_line) > 0 ? date('Y-m-d', strtotime($change->initiate_time_line)) : '' }}
        </td>
        <td class="text-center">
            {{ strtotime($change->end_time_line) > 0 ? date('Y-m-d', strtotime($change->end_time_line)) : '' }}
        </td>
        <td class="text-center">
            {{ $change->weightage }}
        </td>
        <td class="text-right">
            {{ systemMoneyFormat($change->budget) }}
        </td>
        <td class="text-center">
            {{ ucwords($change->status) }}
        </td>
        <td class="text-center">
            <a class="btn btn-xs mb-2 {{ $change->change_status == 'approved' ? 'btn-success' : ($change->change_status == 'pending' ? 'btn-warning' : ($change->change_status == 'denied' ? 'btn-warning' : '')) }}">{{ ucwords($change->change_status) }}</a>
        </td>
    </tr>
    @endforeach
    @endif
   </tbody>
</table>
