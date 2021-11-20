@if(count($orderwise)>0)
	@foreach($orderwise as $order)
	@if(count($order->po)>0)
		@php $extra = count($order->po)+1; @endphp
		<tr class="order">
			<td rowspan="{{($order->span+$extra)}}">
				{{$order->info->order_code}}
			</td>
			<td rowspan="{{($order->span+$extra)}}">
				{{$order->info->style['stl_no']}}
			</td>
			<td rowspan="{{($order->span+$extra)}}">
				<input type="text" name="hs_code[{{$order->hs_code->id}}]" id="hs_code[]" value="{{$order->hs_code->hs_code}}" placeholder="Enter HS Code" />
			</td>
			<td colspan="21" style="display: none;"></td>
		</tr>
		@foreach($order->po as $key => $powise)
			@php 
				$pospan = count($powise)+1;
				$pocount = 0;
			@endphp
			@foreach($powise as $color)
				@php $pocount +=1; @endphp
				@if($pocount == 1)
				<tr class="po">
						<td rowspan="{{$pospan}}">{{$color->po_no}}</td>
						<td rowspan="{{$pospan}}">{{$color->cnt_name}}</td>
						<td colspan="18" style="display: none;"></td>
				</tr>
				@endif
			@endforeach
			@foreach($powise as $color)
				@php $rem = $color->po_qty-$color->total_inv_qty; @endphp
				<tr class="po-row po-active">
					<td>
						<!-- <div class="checkbox">
							<label>
								<input name="form-field-checkbox" class="po-check ace ace-checkbox-2" type="checkbox"checked>
								<span class="lbl"> {{$color->clr_name}}</span>
							</label>
						</div> -->
						{{$color->clr_name}}
						<input type="hidden" name="clr_id[]" value='{{$color->id}}'>

					</td>
					<td>
				   		<input type="text"  class="form-control" name="dept_isd[{{$color->id}}]" id="dept_isd[{{$color->id}}]" placeholder="Enter" value="{{$color->dept_no_isd}}" />
				   	</td>
				   	<td>
				   		<input type="text"  name="po_qty[{{$color->id}}]" id="po_qty[{{$color->id}}]" class="form-control po_qty" placeholder="" value="{{$color->po_qty}}" readonly/>
				   	</td>
				   	<td>
				   		<input type="text"  name="rem_qty[{{$color->id}}]" id="po_qty[{{$color->id}}]" class="form-control rem_qty" placeholder="" value="{{($rem)}}" readonly/>
				   	</td>
				   	<td>
				   		<input type="text"  class="form-control inv_qty" name="inv_qty[{{$color->id}}]" id="inv_qty[{{$color->id}}]" placeholder="Enter" value="{{$color->inv_qty}}" />
				   	</td>
				   	<td>
				   		<input type="text"  class="form-control unit_price1" name="unit_price1[{{$color->id}}]" id="unit_price1[{{$color->id}}]" placeholder="" value="{{$color->unit_price}}" readonly/>
				   	</td>
				   	<td>
				   		<input type="text"  class="form-control" name="unit_price2[{{$color->id}}]" id="unit_price2[{{$color->id}}]" placeholder="Enter" value="{{$color->unit_price2}}" />
				   	</td>
				   	<td>
				   		<input type="text" class="form-control unit_value" name="unit_value[{{$color->id}}]" id="unit_value[{{$color->id}}]" value="{{($color->inv_qty*$color->unit_price)}}" readonly />
				   	</td>
				   	<td>
				   		<select name="currency[{{$color->id}}]" class="form-control no-padding no-select">
				           <option value="USD" @if($color->currency == 'USD') selected @endif >$ USD</option>
				           <option value="EUR" @if($color->currency == 'EUR') selected @endif>€ EUR</option>
				           <option value="GBP" @if($color->currency == 'GBP') selected @endif>£ GBP</option>
				           <option value="Tk" @if($color->currency == 'Tk') selected @endif> ৳ Tk</option>
				       	</select>
				   	</td>
				   	<td>
				   		<input type="text" class="form-control cnt" name="cnt[{{$color->id}}]" id="cnt[{{$color->id}}]"  value="{{$color->ctn}}" />
				   	</td>
				   	<td>
				   		<input type="text" class="form-control agent_unit_price" name="agent_unit_price[{{$color->id}}]" id="agent_unit_price[{{$color->id}}]"   value="{{$color->agent_unit_price}}" />
				   	</td>
				   	<td>
				   		<input type="text" class="form-control agent_value" name="agent_value[{{$color->id}}]" id="agent_value[{{$color->id}}]"  placeholder="" value="{{($color->agent_unit_price*$color->inv_qty)}}" readonly />
				   	</td>
					<td>
						<input type="text"  class="form-control fob_date" name="fob_date[{{$color->id}}]" id="fob_date[{{$color->id}}]" value="" />
					</td>
					<td>
						<input type="text"  class="form-control cbm" name="cbm[{{$color->id}}]" id="cbm[{{$color->id}}]"  placeholder="Enter" value="{{$color->cbm}}" />
					</td>
					<td>
						<input type="text" class="form-control gross_weight" name="gross_weight[{{$color->id}}]" id="gross_weight[{{$color->id}}]"  placeholder="Enter" value="{{$color->gross_wt}}" />
					</td>
					<td>
						<input type="text" class="form-control net_weight" name="net_weight[{{$color->id}}]" id="net_weight[{{$color->id}}]"  placeholder="Enter" value="{{$color->net_wt}}" />
					</td>
					<td>
						<input type="text" class="form-control nn_weight" name="nn_weight[{{$color->id}}]" id="nn_weight[{{$color->id}}]"  placeholder="Enter" value="{{$color->n_n_wt}}" />
					</td>
				</tr>
			@endforeach
		@endforeach
	@endif
	@endforeach
@else
	<tr><td></td><td colspan="21">No data found!</td></tr>
@endif
