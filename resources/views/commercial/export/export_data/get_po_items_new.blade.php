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
				<input type="text" name="hs_code[{{$order->info->order_id}}]" id="hs_code[]" value=""placeholder="Enter HS Code" />
			</td>
			<td colspan="21" style="display: none;"></td>
		</tr>
		@foreach($order->po as $key => $powise)
			@php 
				$pospan = count($powise)+1;
				$pocount = 0;
				//style="border-left:5px solid {{$color->clr_code}};"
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
				@php $rem = $color->po_qty-$color->inv_qty; @endphp
				<tr class="po-row po-active">
					<td >
						<input type="hidden" name="order_id[]" value='{{$color->mr_order_entry_order_id}}'>
						<input type="hidden" name="stl_id[]" value='{{$color->stl_id}}'>
						<input type="hidden" name="po_id[]" value='{{$color->po_id}}'>
						<input type="hidden" name="clr_id[]" value='{{$color->clr_id}}'>
						<div class="checkbox">
							<label>
								<input name="form-field-checkbox" class="po-check ace ace-checkbox-2" type="checkbox"checked>
								<span class="lbl"> {{$color->clr_name}}</span>
							</label>
						</div>
					</td>
					<td>
				   		<input type="text"  class="form-control" name="dept_isd[]" id="dept_isd[]" placeholder="Enter" value="" />
				   	</td>
				   	<td>
				   		<input type="text"  name="po_qty[]" id="po_qty[]" class="form-control po_qty" placeholder="" value="{{$color->po_qty}}" readonly/>
				   	</td>
				   	<td>
				   		<input type="text"  name="rem_qty[]" id="po_qty[]" class="form-control rem_qty" placeholder="" value="{{($rem)}}" readonly/>
				   	</td>
				   	<td>
				   		<input type="text"  class="form-control inv_qty" name="inv_qty[]" id="inv_qty[]" placeholder="Enter" value="{{($rem)}}" />
				   	</td>
				   	<td>
				   		<input type="text"  class="form-control unit_price1" name="unit_price1[]" id="unit_price1[]" placeholder="" value="{{$color->agent_fob}}" readonly/>
				   	</td>
				   	<td>
				   		<input type="text"  class="form-control" name="unit_price2[]" id="unit_price2[]" placeholder="Enter" value="{{$color->agent_fob}}" />
				   	</td>
				   	<td>
				   		<input type="text" class="form-control unit_value" name="unit_value[]" id="unit_value[]" value="{{(($rem)*$color->agent_fob)}}" readonly />
				   	</td>
				   	<td>
				   		<select name="currency[]" class="form-control no-padding no-select">
				           <option value="USD">$ USD</option>
				           <option value="EUR">€ EUR</option>
				           <option value="GBP">£ GBP</option>
				           <option value="Tk"> ৳ Tk</option>
				       	</select>
				   	</td>
				   	<td>
				   		<input type="text" class="form-control cnt" name="cnt[]" id="cnt[]"  value="0" />
				   	</td>
				   	<td>
				   		<input type="text" class="form-control agent_unit_price" name="agent_unit_price[]" id="agent_unit_price[]"   value="0" />
				   	</td>
				   	<td>
				   		<input type="text" class="form-control agent_value" name="agent_value[]" id="agent_value[]"  placeholder="" value="0" readonly />
				   	</td>
					<td>
						<input type="text"  class="form-control fob_date" name="fob_date[]" id="fob_date[]" value="" />
					</td>
					<td>
						<input type="text"  class="form-control cbm" name="cbm[]" id="cbm[]"  placeholder="Enter" value="" />
					</td>
					<td>
						<input type="text" class="form-control gross_weight" name="gross_weight[]" id="gross_weight[]"  placeholder="Enter" value="" />
					</td>
					<td>
						<input type="text" class="form-control net_weight" name="net_weight[]" id="net_weight[]"  placeholder="Enter" value="" />
					</td>
					<td>
						<input type="text" class="form-control nn_weight" name="nn_weight[]" id="nn_weight[]"  placeholder="Enter" value="" />
					</td>
				</tr>
			@endforeach
		@endforeach
	@endif
	@endforeach
@else
	<tr><td></td><td colspan="21">No data found!</td></tr>
@endif
