
  {{-- <tbody> --}}
  	@foreach($pi as $BookingInfo)
    <tr class="row-t tr_booking_id_{{$BookingInfo->mr_booking_id}}">

		<td  class="vertical-align-center">{{$BookingInfo->mr_booking_id}}
        </td>
        <input type="hidden" name="data[]" value="{{ json_encode($BookingInfo)}}" class="form-control" readonly>
        
		<td  class="vertical-align-center">{{$BookingInfo->mcat_name}}</td>
		<td  class="vertical-align-center">{{$BookingInfo->item_name}}</td>
		<td  class="vertical-align-center">{{$BookingInfo->art_name}}</td>
		<td  class="vertical-align-center">{{$BookingInfo->sup_name}}</td>
		<td  class="vertical-align-center">{{$BookingInfo->consumption}}</td>
		<td  class="vertical-align-center">{{$BookingInfo->uom}}</td>
		<td  class="vertical-align-center">{{$BookingInfo->booking_unit_price}}</td>
		<td  class="vertical-align-center">{{$BookingInfo->booking_unit_price}}</td>
		<td  class="vertical-align-center">{{$BookingInfo->clr_name}}</td>
		<td  class="vertical-align-center">{{$BookingInfo->size}}</td>
		<td  class="vertical-align-center">{{$BookingInfo->currency}}</td>
		<td  class="vertical-align-center 
        @if($BookingInfo->mr_cat_item_mcat_id == 1) fab_booking_qty 
        @elseif($BookingInfo->mr_cat_item_mcat_id == 2) sw_booking_qty 
        @elseif($BookingInfo->mr_cat_item_mcat_id == 3) fin_booking_qty @endif">{{$BookingInfo->total_booked}}</td>
        <td  class="vertical-align-center 
        @if($BookingInfo->mr_cat_item_mcat_id == 1) fab_pi_qty 
        @elseif($BookingInfo->mr_cat_item_mcat_id == 2) sw_pi_qty 
        @elseif($BookingInfo->mr_cat_item_mcat_id == 3) fin_pi_qty @endif">{{$BookingInfo->booking_qty}}</td>
		<td  class="vertical-align-center 
        @if($BookingInfo->mr_cat_item_mcat_id == 1) fab_pi_value 
        @elseif($BookingInfo->mr_cat_item_mcat_id == 2) sw_pi_value 
        @elseif($BookingInfo->mr_cat_item_mcat_id == 3) fin_pi_value @endif">{{$BookingInfo->booking_value}}</td>
		<td  class="vertical-align-center">{{$BookingInfo->delivery_date}}</td>
	</tr>
    @endforeach

    



  {{-- </tbody> --}}

 {{-- 'a.mr_booking_id',
            	'b.unit_id',
            	'b.mr_buyer_b_id',
            	'a.mr_supplier_sup_id',
            	'a.order_id',
            	'a.mr_order_bom_costing_booking_id',
            	'a.mr_cat_item_mcat_id',
            	'a.mr_cat_item_id',
    	        'c.sup_name',
    	        'e.mcat_name',
    	        'd.item_name',
    	        'g.clr_name',
    	        'h.art_name',
    	        'a.size',
    	        'f.consumption',
    	        'f.extra_percent',
    	        'f.uom',
    	        'a.req_qty',
    	        'a.booking_unit_price',
    	        'a.booking_value',
    	        'a.currency',
    	        'a.delivery_date' --}}
