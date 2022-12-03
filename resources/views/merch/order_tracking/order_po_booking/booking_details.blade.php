@php
    $currencies=['USD'=>'USD','EUR'=>'EUR','GBP'=>'GBP','TK'=>'TK'];
@endphp
@foreach($bookingdetails as  $bookingdetail)
    @if ($bookingdetail->count()==1)
        <tr id="tr_order_id_{{ $bookingdetail->first()->unit_id }}_{{$bookingdetail->first()->mr_buyer_b_id}}_{{$bookingdetail->first()->order_id}}_{{ $bookingdetail->first()->mr_material_category_mcat_id }}_{{ $bookingdetail->first()->mr_cat_item_id }}" class="table-info">
            <td>{{ $bookingdetail->first()->order_code }}</td>
            {{-- <td></td> --}}
            <td>{{ $bookingdetail->first()->mcat_name }}</td>
            <td>{{ $bookingdetail->first()->item_name }}</td>
            <td>{{ $bookingdetail->first()->stl_description }}</td>
            <td>{{ $bookingdetail->first()->art_name }}</td>
            <td>{{ $bookingdetail->first()->sup_name }}</td>
            <td>{{ $bookingdetail->first()->uom }}</td>
            <td>{{ $bookingdetail->first()->unit_price }}</td>
            <td>{{ $bookingdetail->first()->clr_name }}</td>
            <td>{{ $bookingdetail->first()->size}}
            {{ (isset($bookingdetail->first()->tex_count) && $bookingdetail->first()->tex_count!="")? '/'.$bookingdetail->first()->tex_count:''}}
            </td>
            <td>{{ round($bookingdetail->first()->req_qty,4)}}</td>
            <td>{{ round($bookingdetail->first()->precost_req_qty,4) }}</td>
            <td>

                <div class="form-group has-float-label select-search-group  has-required">
                    <select name="currency[{{$bookingdetail->first()->mr_order_bom_costing_booking_id}}]" class="form-control capitalize select-search " id="currency" required=""  >
                        {{-- <option selected="" disabled="" value="">Choose...</option> --}}
                        @foreach ($currencies as $currencyKey=>$currency)
                            <option value="{{ $currencyKey }}">{{ $currency }}</option>
                        @endforeach
                    </select>
                    {{-- {{ Form::select("currency[]",['USD'=>'USD','EUR'=>'EUR','GBP'=>'GBP','TK'=>'TK'], null, ['class'=>'col-xs-12 form-control disabled-input', 'id'=>'currency', 'name'=>'currency[]']) }} --}}
                </div>
            </td>
            <td>
                <input type="number" name="bookqty[]"   style="background:#FFFFFF;"
            class="form-control changesNoBook bookqty bookqtynotify_{{$bookingdetail->first()->order_id}} bookqty_{{$bookingdetail->first()->mr_order_bom_costing_booking_id}}"  onkeyup="checkBookQty(this, {{$bookingdetail->first()->precost_req_qty}}, {{$bookingdetail->first()->mr_order_bom_costing_booking_id}})" id='bookqty' autocomplete="off">
            </td>



            <input type="hidden" name="order_code[]" id='order_code' value="{{$bookingdetail->first()->order_code}}">
            <input type="hidden" name="aritcal_id[]" id='order_code' value="{{$bookingdetail->first()->art_id}}">
            <input type="hidden" name="orderid[]" id='orderid' value="{{$bookingdetail->first()->order_id}}">
            <input type="hidden" name="maincatid[]" id='maincatid' value="{{ $bookingdetail->first()->mr_material_category_mcat_id }}">
            <input type="hidden" name="itemid[]" id='itemid' value="{{ $bookingdetail->first()->mr_cat_item_id }}">
            <input type="hidden" name="bomid[]" id='mr_order_bom_costing_booking_id' value="{{ $bookingdetail->first()->mr_order_bom_costing_booking_id }}">

            <input type="hidden" name="color[]" id='color_id' value="{{ $bookingdetail->first()->clr_id }}">

            <input type="hidden" name="size[]" id='size' value="{{ $bookingdetail->first()->size }}">
            <input type="hidden" name="gmtqty[]" id='gmtqty' value="{{ $bookingdetail->first()->req_qty }}">
            <input type="hidden" name="req_qty[]" id='req_qty' value="{{ $bookingdetail->first()->precost_req_qty }}">
            <input type="hidden" name="bom_cost_id[]" id='bom_cost_id' value="{{ $bookingdetail->first()->mr_order_bom_costing_booking_id }}">


        </tr>
    @else


        <tr id="tr_order_id_{{ $bookingdetail->first()->unit_id }}_{{$bookingdetail->first()->mr_buyer_b_id}}_{{$bookingdetail->first()->order_id}}_{{ $bookingdetail->first()->mr_material_category_mcat_id }}_{{ $bookingdetail->first()->mr_cat_item_id }}" class="table-info">
            <td>
                @foreach ($bookingdetail as $item)
                    {{ $item->order_code }}
                @endforeach
            </td>
            {{-- <td></td> --}}
            <td>{{ $bookingdetail->first()->mcat_name }}</td>
            <td>{{ $bookingdetail->first()->item_name }}</td>
            <td>{{ $bookingdetail->first()->stl_description }}</td>
            <td>{{ $bookingdetail->first()->art_name }}</td>
            <td>{{ $bookingdetail->first()->sup_name }}</td>
            <td>{{ $bookingdetail->first()->uom }}</td>
            <td>{{ $bookingdetail->first()->unit_price }}</td>
            <td>{{ $bookingdetail->first()->clr_name }}</td>
            <td>{{ $bookingdetail->first()->size}}  {{(isset($bookingdetail->first()->tex_count)&&$bookingdetail->first()->tex_count!="")? '/'.$bookingdetail->first()->tex_count:''}}</td>

            @php
                $req_qty = 0;
                $precost_req_qty = 0;
                $bom_cost_id = '';


                $numItems = count($bookingdetail);
                $itemIndex = 0;
            @endphp

            @foreach ($bookingdetail as $item)
                @php
                    $bom_cost_id .= $item->mr_order_bom_costing_booking_id;
                    $req_qty += (double)$item->req_qty;
                    $precost_req_qty += (double)$item->precost_req_qty;
                    if(++$itemIndex != $numItems) {
                        $bom_cost_id .= '-';
                    }
                @endphp
            @endforeach
            <td>{{ round($req_qty,4) }}</td>
            <td>{{ round($precost_req_qty,4) }}</td>
            <td>
                <div class="form-group has-float-label select-search-group  has-required">
                    <select name="currency[{{$bom_cost_id}}]" class="form-control capitalize select-search " id="currency" required=""  >
                        {{-- <option selected="" disabled="" value="">Choose...</option> --}}
                        @foreach ($currencies as $currencyKey=>$currency)
                            <option value="{{ $currencyKey }}">{{ $currency }}</option>
                        @endforeach
                    </select>
                    {{-- {{ Form::select("currency[]",['USD'=>'USD','EUR'=>'EUR','GBP'=>'GBP','TK'=>'TK'], null, ['class'=>'col-xs-12 form-control disabled-input', 'id'=>'currency']) }} --}}
                </div>
            </td>
            <td onclick="multipleBookingModal('{{$bom_cost_id}}',{{$bookingdetail->first()->unit_id}},{{$bookingdetail->first()->mr_buyer_b_id}},{{$bookingdetail->first()->mr_supplier_sup_id}})">
                <input type="number"
                class="form-control mulBookVal_{{$bookingdetail->first()->mr_order_bom_costing_booking_id}}" name="mulbookingVal[]" disabled>
            </td>
        </tr>
    @endif
@endforeach









