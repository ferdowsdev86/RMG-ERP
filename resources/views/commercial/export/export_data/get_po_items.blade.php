@if(count($poList)>0)
	@php $count=0; @endphp
	@foreach($poList as $po)
	@if($po->po_qty>$po->inv_qty)
	@php 
		$count+=1;
		$rem = $po->po_qty-$po->inv_qty;
		if($rem < 0){
			$rem = 0;
		}
	@endphp
		<tr class="purchase_row">
		   	<td class="po" >
		   		{{$po->po_no}} 
		   		<input type="hidden"  name="pono[]" id="mbm_order_no[]" value="{{$po->po_id}}" />
		   	</td>
		   	<td>
		   		{{$po->order_code}}
		       	<input type="hidden"  name="mbm_order_no[]" id="mbm_order_no[]" value="{{$po->order_id}}" />
		   	</td>
		   	<td>
		   		{{$po->cnt_name}}
		   	</td>
		   	<td>
		   		{{$po->stl_no}}
		       <input type="hidden"  name="stl_no[]" id="stl_no[]" value="{{$po->stl_id}}"/>
		   	</td>
		   	<td>
		   		<input type="text"  class="form-control" name="dept_isd[]" id="dept_isd[]" placeholder="Enter" value="" />
		   	</td>
		   	<td>
		   		<input type="text"  name="po_qty[]" id="po_qty[]" class="form-control po_qty" placeholder="" value="{{$po->po_qty}}" readonly/>
		   	</td>
		   	<td>
		   		<input type="text"  name="rem_qty[]" id="po_qty[]" class="form-control rem_qty" placeholder="" value="{{($rem)}}" readonly/>
		   	</td>
		   	<td>
		   		<input type="text"  class="form-control inv_qty" name="inv_qty[]" id="inv_qty[]" placeholder="Enter" value="{{($rem)}}" />
		   	</td>
		   	<td>
		   		<input type="text"  class="form-control unit_price1" name="unit_price1[]" id="unit_price1[]" placeholder="" value="{{$po->agent_fob}}" readonly/>
		   	</td>
		   	<td>
		   		<input type="text"  class="form-control" name="unit_price2[]" id="unit_price2[]" placeholder="Enter" value="0" />
		   	</td>
		   	<td>
		   		<input type="text" class="form-control unit_value" name="unit_value[]" id="unit_value[]" value="{{(($rem)*$po->agent_fob)}}" readonly />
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
				<input type="text"  class="form-control fob_date" name="fob_date[]" id="fob_date[]" value="{{$po->order_delivery_date}}" />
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
			<td>
			   <button type="button" class="btn btn-sm btn-danger RemoveBtn_tbl" ><i class="fa fa-trash"></i></button> 
			</td>
		<tr/>
	@endif
	@endforeach
	@if($count== 0)
		<tr><td></td><td colspan="20">No data found! </td></tr>
	@endif
@else
	<tr><td></td><td colspan="20">No data found!</td></tr>
@endif