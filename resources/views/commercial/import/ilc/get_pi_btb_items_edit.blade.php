@if(count($masterPis)>0)
	@php $items_count = 0; @endphp
	@foreach ($masterPis as $key => $master) 
		@if(in_array($key, $forwardPis))
		@else
			@php 
				$count = 0;
				$sum = 0;
				$rowCounts= count($master)+1;
				$items_count++;
			@endphp
			@foreach($master as $items)
				@php 
					$count++;
					$sum += $items->total_pi_value; 
				@endphp
				@if($count==1)
				<tr>
					<td rowspan="{{$rowCounts}}">
					
						<div class="radio">
							<label>
								<input class="pi_forward_master" name="pi_forward_master" value="{{$items->pfm_id}}" type="radio" class="ace" {{$stat}}>
								<span class="lbl"> {{$items->ref_no}}</span>
							</label>
						</div>
					</td>
				    <td>{{$items->pi_no}}</td>
				    <td>{{$items->total_pi_value}}</td>
			    </tr>
				@else
			    <tr>
				    <td>{{$items->pi_no}}</td>
				    <td>{{$items->total_pi_value}}</td>
			    </tr>
				    
			    </tr>
			    @endif
		    @endforeach
		    <tr>
		    	<th>Total</th>
		    	<th>{{$sum}}</th>
		    </tr>
		@endif

	@endforeach
		@if($items_count == 0)
		<tr><td colspan="3">No Pi found</td></tr>
		@endif
@else
	<tr><td colspan="3">No Pi found</td></tr>
@endif