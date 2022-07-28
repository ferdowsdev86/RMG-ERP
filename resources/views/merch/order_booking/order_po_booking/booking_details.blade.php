


  	@foreach($bookingdetais as  $bookingdetais)
    <tr id="tr_order_id_{{ $bookingdetais->unit_id }}_{{$bookingdetais->mr_buyer_b_id}}_{{$bookingdetais->order_id}}_{{ $bookingdetais->mr_material_category_mcat_id }}_{{ $bookingdetais->mr_cat_item_id }}" class="table-info">
      <td>{{ $bookingdetais->order_code }}</td>
      <td></td>
      <td>{{ $bookingdetais->mcat_name }}</td>
      <td>{{ $bookingdetais->item_name }}</td>
      <td>{{ $bookingdetais->stl_description }}</td>
      <td>{{ $bookingdetais->art_name }}</td>
      <td>{{ $bookingdetais->sup_name }}</td>
      <td>{{ $bookingdetais->uom }}</td>
      <td>{{ $bookingdetais->unit_price }}</td>
      <td>{{ $bookingdetais->clr_name }}</td>
      <td>{{ $bookingdetais->size}}</td>
      <td>{{ $bookingdetais->req_qty}}</td>
      <td>{{ $bookingdetais->precost_req_qty }}</td>
      {{-- <td>{{ $bookingdetais->Total_Price }}</td> --}}
      <td>
        <div class="form-group has-float-label select-search-group  has-required">
                                       {{ Form::select("currency[]",['USD'=>'USD','EUR'=>'EUR','GBP'=>'GBP','TK'=>'TK'], null, ['class'=>'col-xs-12 form-control disabled-input', 'id'=>'currency']) }}

        </div>
      </td>
      <td>
        <input type="text" name="bookqty[]"   style="background:#FFFFFF;"
        class="form-control changesNoBook bookqty bookqtynotify_{{$bookingdetais->order_id}}"  onkeyup="checkBookQty(this, {{$bookingdetais->precost_req_qty}}, {{$bookingdetais->order_id}})" id='bookqty'>
      </td>

      {{-- <td>
        <input type="text" name="bookunitprice[]" class="form-control changesNoBook bookunitprice"  style="background:#FFFFFF;" class="form-control" id='bookunitprice'>
      </td>

      <td>
        <input type="text" name="booking_total_Price[]" style="background:#FFFFFF;"
        class="form-control booking_total_Price" redonly id='booking_total_Price'>
      </td> --}}

      <input type="hidden" name="order_code[]" id='order_code' value="{{$bookingdetais->order_code}}">
      <input type="hidden" name="aritcal_id[]" id='order_code' value="{{$bookingdetais->art_id}}">
      <input type="hidden" name="orderid[]" id='orderid' value="{{$bookingdetais->order_id}}">
      <input type="hidden" name="maincatid[]" id='maincatid' value="{{ $bookingdetais->mr_material_category_mcat_id }}">
      <input type="hidden" name="itemid[]" id='itemid' value="{{ $bookingdetais->mr_cat_item_id }}">
      <input type="hidden" name="bomid[]" id='mr_order_bom_costing_booking_id' value="{{ $bookingdetais->mr_order_bom_costing_booking_id }}">

      <input type="hidden" name="color[]" id='color_id' value="{{ $bookingdetais->clr_id }}">

      <input type="hidden" name="size[]" id='size' value="{{ $bookingdetais->size }}">
      <input type="hidden" name="gmtqty[]" id='gmtqty' value="{{ $bookingdetais->req_qty }}">
      <input type="hidden" name="req_qty[]" id='req_qty' value="{{ $bookingdetais->precost_req_qty }}">
     {{--  <input type="hidden" name="total_Price[]" id='mr_order_bom_costing_booking_id' value="{{ $bookingdetais->Total_Price }}"> --}}

    </tr>
    @endforeach




