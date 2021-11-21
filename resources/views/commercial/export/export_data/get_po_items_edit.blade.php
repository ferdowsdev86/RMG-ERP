@if(count($poList)>0)
	@foreach($poList as $po)
	@php
		$rem = $po->po_qty-$po->total_inv_qty+$po->inv_qty;
		if($rem < 0){
			$rem = 0;
		}
	@endphp
		<tr class="purchase_row">
		   	<td class="po" >
		   		{{$po->po_no}}
		   		<input type="hidden" name="exp_e1_id[]" value="{{$po->id}}"> 
		   	</td>
		   	<td>
		   		{{$po->order_code}}
		   	</td>
		   	<td>
		   		{{$po->cnt_name}}
		   	</td>
		   	<td>
		   		{{$po->stl_no}}
		   	</td>
		   	<td>
		   		<input type="text"  class="form-control" name="dept_isd[{{$po->id}}]" id="dept_isd[]" placeholder="Enter" value="{{$po->dept_no_isd}}" />
		   	</td>
		   	<td>
		   		<input type="text"  name="po_qty[{{$po->id}}]" id="po_qty[]" class="form-control po_qty" placeholder="" value="{{$po->po_qty}}" readonly/>
		   	</td>
		   	<td>
		   		<input type="text"  name="rem_qty[{{$po->id}}]" id="po_qty[]" class="form-control rem_qty" placeholder="" value="{{($rem)}}" readonly/>
		   	</td>
		   	<td>
		   		<input type="text"  class="form-control inv_qty" name="inv_qty[{{$po->id}}]" id="inv_qty[{{$po->id}}]" placeholder="Enter" value="{{($po->inv_qty)}}" />
		   	</td>
		   	<td>
		   		<input type="text"  class="form-control unit_price1" name="unit_price1[{{$po->id}}]" id="unit_price1[]" placeholder="" value="{{$po->unit_price}}" readonly/>
		   	</td>
		   	<td>
		   		<input type="text"  class="form-control" name="unit_price2[{{$po->id}}]" id="unit_price2[]" placeholder="Enter" value="{{$po->unit_price2}}" />
		   	</td>
		   	<td>
		   		<input type="text" class="form-control unit_value" name="unit_value[{{$po->id}}]" id="unit_value[]" value="{{(($po->inv_qty)*$po->unit_price)}}" readonly />
		   	</td>
		   	<td>
		   		<select name="currency[{{$po->id}}]" class="form-control no-padding no-select">
		           <option value="USD" @if($po->currency=='USD') selected="selected"  @endif>USD</option>
                    <option value="EUR" @if($po->currency=='EUR') selected="selected"  @endif>EUR</option>
                    <option value="GBP" @if($po->currency=='GBP') selected="selected"  @endif>GBP</option>
                    <option value="TK" @if($po->currency=='TK') selected="selected"  @endif>TK</option>
		       	</select>
		   	</td>
		   	<td>
		   		<input type="text" class="form-control cnt" name="cnt[{{$po->id}}]" id="cnt[]"  value="{{$po->ctn}}" />
		   	</td>
		   	<td>
		   		<input type="text" class="form-control agent_unit_price" name="agent_unit_price[{{$po->id}}]" id="agent_unit_price[]"   value="{{$po->agent_unit_price}}" />
		   	</td>
		   	<td>
		   		<input type="text" class="form-control agent_value" name="agent_value[{{$po->id}}]" id="agent_value[]"  placeholder="" value="{{($po->agent_unit_price*$po->inv_qty)}}" readonly />
		   	</td>
			<td>
				<input type="text"  class="form-control fob_date datepicker" name="fob_date[{{$po->id}}]" id="fob_date[]" value="{{$po->order_delivery_date}}" />
			</td>
			<td>
				<input type="text"  class="form-control cbm" name="cbm[{{$po->id}}]" id="cbm[]"  placeholder="Enter" value="{{$po->cbm}}" />
			</td>
			<td>
				<input type="text" class="form-control gross_weight" name="gross_weight[{{$po->id}}]" id="gross_weight[]"  placeholder="Enter" value="{{$po->gross_wt}}" />
			</td>
			<td>
				<input type="text" class="form-control net_weight" name="net_weight[{{$po->id}}]" id="net_weight[]"  placeholder="Enter" value="{{$po->net_wt}}" />
			</td>
			<td>
				<input type="text" class="form-control nn_weight" name="nn_weight[{{$po->id}}]" id="nn_weight[]"  placeholder="Enter" value="{{$po->n_n_wt}}" />
			</td>
			<td>
			   <button type="button" class="btn btn-sm btn-danger RemoveBtn_tbl" disabled="disabled"><i class="fa fa-trash"></i></button> 
			</td>
		<tr/>
	@endforeach
@else
	<tr><td></td><td colspan="20">No data found!</td></tr>
@endif