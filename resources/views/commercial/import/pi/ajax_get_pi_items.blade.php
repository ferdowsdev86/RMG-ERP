@if(count($masterPis)>0)
	@php
		if($btbExist){
		 	$className = 'supplier_pi_checkbox amemded_pi_checkbox';
		} 
		else{
		 	$className = 'supplier_pi_checkbox';
		}
	@endphp
	@foreach ($masterPis as $master) 
	    <tr>
	    <td>{{$master->pi_no}}</td>
	    <td>{{$master->total_pi_qty}}</td>
	    <td>{{$master->total_pi_value}}</td>
	    <td>
	    	@if(in_array($master->id, $forwardPis))
	    		<input type="checkbox" class="{{$className}}" data-prev="{{$master->pi_no}}" data-pi="{{$master->total_pi_value}}"  value="{{$master->id}}" checked >
	    		<input  class="forwarding_pi" type="hidden" name="forwarding_pi[]" value="{{$master->id}}">
	    	@else
	    		<input type="checkbox" class="{{$className}}" data-new="{{$master->pi_no}}"" data-pi="{{$master->total_pi_value}}"  value="{{$master->id}}">
	    	@endif
	    </td>
	    </tr>
	@endforeach
@else
	<tr><td colspan="4">No Pi found</td></tr>
@endif