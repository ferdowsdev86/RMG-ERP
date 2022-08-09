


<table class="table table-bordered">

  <tbody>
  	@foreach($bookrequired as $booking)
      <tr>
      <td>{{ $booking->order_code }}</td>
      <td>{{ $booking->sup_name }} ({{ $booking->item_name }})</td>
      <td>
        {{ $booking->stl_no }}
        @if (isset($booking->se_name))
            ({{ $booking->se_name }})
        @endif

      </td>
      <td class="bg-primary" style="text-align: center; color: black;"> <b>{{ $booking->precost_req_qty }}</b></td>
      <td class="bg-success" style="text-align: center; color: black;"><b>{{ $booking->totalBook??0 }}</b></td>
      <td class="bg-info" style="text-align: center; color: red;"><b> {{ $booking->percentage??0 }}</b></td>
      <td>{{ $booking->order_delivery_date }}</td>
      <td>
      <input type="checkbox" class="supplier_order_checkbox" name="supplier_order_checkbox[]" value="{{$booking->mr_order_bom_costing_booking_id}}" id="bookid_{{ $booking->unit_id }}_{{$booking->mr_buyer_b_id}}_{{$booking->order_id}}_{{ $booking->mr_material_category_mcat_id }}_{{ $booking->mr_cat_item_id }}_{{$booking->mr_article_id}}_{{$booking->clr_id}}_{{$booking->size}}_{{$booking->precost_req_qty}}"
      data-supid="{{ $booking->mr_supplier_sup_id }}"
      data-buyer="{{$booking->mr_buyer_b_id}}"
      data-uid="{{ $booking->unit_id }}"
      data-maincat="{{ $booking->mr_material_category_mcat_id }}"
      data-item="{{ $booking->mr_cat_item_id }}"
      data-order="{{$booking->order_id}}"
      data-articalid="{{$booking->mr_article_id}}"
      data-colorid="{{$booking->clr_id}}"
      data-size="{{$booking->size}}"
      data-requiredqtyid="{{$booking->precost_req_qty}}">

      </td>


    </tr>
    @endforeach


  </tbody>
</table>
