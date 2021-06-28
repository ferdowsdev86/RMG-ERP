@php 
	$designations = designation_by_id(); 
	$bill_type = bill_type_by_id(); 
@endphp
<div class="row">
	<div class="col-sm-4">
		<h6 class="label-head mb-3">Basic Information </h6>
		<p><b>Name</b> : {{$shift->hr_shift_name}}</p>
        <p><b>Unit</b> : {{$shift->unit->hr_unit_name}}</p>
        <p><b>Start Time</b> : {{$shift->hr_shift_start_time}}</p>
        <p><b>End Time</b> : {{$shift->hr_shift_end_time}}</p>


        <h6 class="label-head mb-2 mt-3">Bill </h6>
		<ul class="iq-timeline">
			@foreach($shift->bills as $bill)
            <li>
               <div class="timeline-dots border-success"></div>
               <h6 class=""><strong>{{$bill_type[$bill->hr_bill_type_id]}}</strong></h6>

            </li>
         @endforeach
      </ul>



	</div>
	<div class="col-sm-4">
		<h6 class="label-head mb-3">Break </h6>
		<b>Default Break:</b> {{$shift->hr_shift_break_time}} Min(s) <br>
		<b>Break Start:</b> {{$shift->hr_default_break_start}} <br>
		<b>Custom Rules:</b>
		<ul class="iq-timeline">
			@foreach($shift->customBreaks as $cb)
            <li>
               <div class="timeline-dots border-success"></div>
               <h6 class=""><strong>{{$cb->break_time}} Min(s)</strong></h6>
               <p class="mt-1">
               		@if($cb->days)
               		on <span class="text-danger">{{$cb->days}}</span> <br>
               		@endif
               		@if($cb->designations)
	               		for 
	               			@foreach(explode(",", $cb->designations) as $dg)
	               				<span class="badge badge-dark">{{$designations[$dg]['hr_designation_name']}}</span> 
	               			@endforeach 
	               		<br>
               		@endif

               		@if($cb->start_date)
               		Start Date: {{$cb->start_date}}
               		@endif
               		@if($cb->start_date)
               		End Date: {{$cb->end_date}}
               		@endif
               </p>
            </li>
            @endforeach
         </ul>
		
	</div>
	<div class="col-sm-4">
		<h6 class="label-head mb-3">History </h6>
		@if(count($shift->histories) > 0)
        <ul class="iq-timeline">
            @foreach($shift->histories as $history)
            <li>
               <div class="timeline-dots border-success"></div>
               <h6 class=""><strong>{{$history->hr_shift_start_time}}</strong> - <strong>{{$history->hr_shift_out_time}}</strong></h6>
               <p>Break: {{$history->hr_shift_break_time}} Minute(s)</p>
               <span class="text-muted">
                    {{$history->start_date??'_______'}}
                    to
                    {{$history->end_date??'continue'}}
                </span>

            </li>
           @endforeach
      </ul>
    @else
    <p>No history found!</p>
    @endif
		
	</div>
	
</div>