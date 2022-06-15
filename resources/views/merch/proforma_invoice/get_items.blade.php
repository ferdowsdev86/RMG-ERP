
  {{-- <tbody> --}}
  	@foreach($pi as $BookingInfo)
    <tr class="row-t tr_booking_id_{{$BookingInfo->id}}">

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
		{{-- <td  class="vertical-align-center">{{$BookingInfo->booking_unit_price}}</td> --}}
		<td  class="vertical-align-center">{{$BookingInfo->clr_name}}</td>
		<td  class="vertical-align-center">{{$BookingInfo->size}}</td>
		<td  class="vertical-align-center">{{$BookingInfo->currency}}</td>
		<td  class="vertical-align-center changesNoBook
        @if($BookingInfo->mr_cat_item_mcat_id == 1) fab_booking_qty
        @elseif($BookingInfo->mr_cat_item_mcat_id == 2) sw_booking_qty
        @elseif($BookingInfo->mr_cat_item_mcat_id == 3) fin_booking_qty @endif" id="bookingQty_{{$BookingInfo->id}}">{{$BookingInfo->total_booked}}</td>
        {{-- <td  class="vertical-align-center
        @if($BookingInfo->mr_cat_item_mcat_id == 1) fab_pi_qty
        @elseif($BookingInfo->mr_cat_item_mcat_id == 2) sw_pi_qty
        @elseif($BookingInfo->mr_cat_item_mcat_id == 3) fin_pi_qty @endif">{{$BookingInfo->booking_qty}}</td> --}}
		<td class="vertical-align-center">
			<input type="text" name="piQty[]" value="{{$BookingInfo->total_booked}}" class="form-control changesNoBook
			@if($BookingInfo->mr_cat_item_mcat_id == 1) fab_pi_qty
			@elseif($BookingInfo->mr_cat_item_mcat_id == 2) sw_pi_qty
			@elseif($BookingInfo->mr_cat_item_mcat_id == 3) fin_pi_qty @endif"  style="background:#FFFFFF;" onkeypress="return IsNumeric(event);" class="form-control" data-id = "{{ $BookingInfo->id }}"  id="piQty_{{$BookingInfo->id}}">
		</td>

		<td class="vertical-align-center">
			<input type="text" name="piUnitPrice[]" class="form-control changesNoBook bookunitprice
			@if($BookingInfo->mr_cat_item_mcat_id == 1) fab_pi_unit_price
			@elseif($BookingInfo->mr_cat_item_mcat_id == 2) sw_pi_unit_price
			@elseif($BookingInfo->mr_cat_item_mcat_id == 3) fin_pi_unit_price @endif"  style="background:#FFFFFF;" onkeypress="return IsNumeric(event);" class="form-control" data-id = "{{ $BookingInfo->id }}"  id="piUnitPrice_{{$BookingInfo->id}}" value="0" onclick="this.select()">
		</td>
		<td  class="vertical-align-center changesNoBook
        @if($BookingInfo->mr_cat_item_mcat_id == 1) fab_pi_value
        @elseif($BookingInfo->mr_cat_item_mcat_id == 2) sw_pi_value
        @elseif($BookingInfo->mr_cat_item_mcat_id == 3) fin_pi_value @endif" id="piValue_{{$BookingInfo->id}}"></td>

		{{-- <td  class="vertical-align-center">{{$BookingInfo->delivery_date}}</td> --}}
		<input type="hidden" id="pi-value-input_{{$BookingInfo->id}}" name="pi_value[]" value="0">

	</tr>

    @endforeach




