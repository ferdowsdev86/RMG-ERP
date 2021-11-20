<style type="text/css">
	.vertical-align-center{
		background: :#fff;
	}
</style>
<table class="table table-bordered table-striped" id="boms_table" >
    
    <thead>
        <tr>
            <th>Main Category</th>
            <th>Item</th>
            <th>Article</th>
            <th>Construction<br>
            <th>Consumption <br>
            & Extra (%)</th>
            <th>Uom</th>
            <th>Unit Price</th>
            <th>Color</th>
            <th>Size</th>
            <th>Currency</th>
            <th>PI Qty</th>
            <th>Shipped Qty</th>
            <th>Rem. Qty</th>
            <th>PI Value</th>
        </tr>
    </thead>
    <tbody id="tbody_bomitems">
		@foreach($bom As $cat)
			@foreach($cat As $key => $items)
					@php 
						$count = 0;
						$rowCounts= 0;
					@endphp
					@foreach($items As $key => $item)

						@php 	
							if($item->pi_qty>0){
								$rowCounts++; 
							}
						@endphp
					@endforeach

					@foreach($items As $key => $item)
						@if($item->pi_qty>0)
							@php 
								$count++;
								$remQty = abs(round(($item->pi_qty)-($item->shipped_qty),2)); 
							@endphp
							@if($count==1)
								<tr>
									<td rowspan="{{$rowCounts}}" class="vertical-align-center">
										{{$item->mcat_name}} <br>({{$item->order_code}})
									</td>
									<td rowspan="{{$rowCounts}}" class="vertical-align-center">
										{{$item->item_name}}
									</td>
									<td rowspan="{{$rowCounts}}" class="vertical-align-center">
										{{$item->art_name}}
									</td>
									<td rowspan="{{$rowCounts}}" class="vertical-align-center">
										{{$item->sup_name}}
									</td>
									<td rowspan="{{$rowCounts}}" class="vertical-align-center">
										{{($item->consumption)+(($item->consumption)*($item->extra_percent)/100)}}
									</td>
									<td rowspan="{{$rowCounts}}" class="vertical-align-center">
										{{$item->uom}}
									</td>
									<td rowspan="{{$rowCounts}}" class="vertical-align-center">
										{{$item->precost_unit_price}}
									</td>
									<td>{{$item->clr_name}}</td>
									<td>{{$item->mr_product_pallete_name}}</td>
									<td>{{$item->currency}} </td>
									<td>{{$item->pi_qty}} </td>
									<td>{{$item->shipped_qty}}</td>
									<td>
									@if($remQty>0)
										<span class="text-danger">{{$remQty}}</span>
									@else
										0
									@endif
									</td>
									<td>{{($item->pi_qty)*($item->precost_unit_price)}}</td>
								</tr>
							@else

								<tr>
									<td>{{$item->clr_name}}</td>
									<td>{{$item->mr_product_pallete_name}}</td>
									<td>{{$item->currency}} </td>
									<td>{{$item->pi_qty}} </td>
									<td>{{$item->shipped_qty}}</td>
									<td>
									@if($remQty>0)
										<span class="text-danger">{{$remQty}}</span>
									@else
										0
									@endif
									</td>
									<td>{{($item->pi_qty)*($item->precost_unit_price)}}</td>
								</tr>
							@endif
						@endif
					@endforeach
			@endforeach
		@endforeach                               
    </tbody>                              
</table>