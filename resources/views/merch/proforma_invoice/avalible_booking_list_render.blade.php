


<table class="table table-bordered">
  
  <tbody>
  	@foreach($booked as $booking)
      <tr>
      <td>{{ $booking->mr_booking_id }}</td>
      <td>{{ $booking->sup_name }} ( {{ $booking->item_name }})</td>
      <td class="bg-primary" style="text-align: center; color: black;"> <b>{{ $booking->total_booked??0 }}</b></td>
      <td class="bg-success" style="text-align: center; color: black;"><b>{{ $booking->balanceqty??0 }}</b></td>
      <td>{{ $booking->delivery_date }}</td>
      <td>
        <input type="checkbox" class="supplier_order_checkbox" id="supplier_order_checkbox_{{ $booking->unit_id }}_{{$booking->mr_buyer_b_id}}_{{$booking->order_id}}_{{ $booking->mr_cat_item_mcat_id }}_{{ $booking->mr_cat_item_id }}_{{ $booking->id }}" 
        data-supid="{{ $booking->mr_supplier_sup_id }}"  
        data-buyer="{{$booking->mr_buyer_b_id}}" 
        data-uid="{{ $booking->unit_id }}" 
        data-maincat="{{ $booking->mr_cat_item_mcat_id }}"
        data-item="{{ $booking->mr_cat_item_id }}" 
        data-order="{{$booking->order_id}}"
        data-bookid="{{$booking->mr_booking_id}}"
        data-id = "{{ $booking->id }}">

      </td>

      
    </tr>
    @endforeach

 
  </tbody>
</table>