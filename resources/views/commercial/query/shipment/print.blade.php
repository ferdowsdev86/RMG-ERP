<style>
	div#header_area, div#body_area h3 {
	    width: 100%;
	    text-align: center;
	}

	div#body_area {
	    width: 100%;
	}

	div#body_area > table {
	    width: 100%;
	}

	div#body_area > table, tr, td,th {
	    border: 1px solid;
	    border-collapse: collapse;
	    text-align: center;
	}
	div#full_body_area {
	    border: 1px solid lightgray;
	    padding: 5px;
	}
	td,th {
	    padding: 5px 0px;
	}
</style>
<div id="full_body_area">
	<div id="header_area">
		<h2 style="margin-bottom: 0px; ">MBM Garments Ltd.</h2>
		<h3 style="margin-top: 5px; margin-bottom: 5px;">Shipment Report @if($type != 'Total') ({{$type}}  Wise) @endif</h3>
		@if(isset($info['unit']))
		<h3 style="margin: 5px 0px;">Unit: {{$info['unit']}}</h3>
		@endif
		@if(isset($info['supplier']))
		<h3 style="margin: 5px 0px;">Supplier: {{$info['supplier']}} 
		</h3>
		@endif
		<h4 style="margin-top: 0px;">{{$title}}</h4>
	</div>
	<div id="body_area">
	@if($type == 'Total')
			<h5 style="text-align:center;"> Total Shipment: {{$data['pi']}}</h5>
			<h5 style="text-align:center;">Total Qty: {{round($data['qty'],2)}}</h5>
			<h5 style="text-align:center;">Total Value: {{$data['value']}} </h5>


	@else
		@php 
			$totalOt=0;
			$totalEmp=0;
			$total = 0;
		@endphp
		
			<table>
				<thead>
					<th>{{$type}} Name</th>
					<th>Shipment</th>
					<th>Qty</th>
					<th>Value</th>
				</thead>
				<tbody>
					@foreach($data as $k=>$page)
					<tr>
						<td style="color:#000;">{{$page['name']}}</td>
						<td>{{$page['pi']}}</td>
						<td>{{round($page['qty'],2)}}</td>
						<td> {{$page['value']}} </td>
					</tr>
					@php 
						$totalOt+=$page['qty'];
						$totalEmp+=$page['value'];
						$total +=$page['pi'];
					@endphp
					@endforeach
					<tr>
						<td style="font-weight: bold;">Total</td>
						<td><b>{{$total}}</b></td>
						<td><b>{{round($totalOt,2)}}</b></td>
						<td><b>{{ $totalEmp }}</b></td>
					</tr>
				</tbody>
			</table>
	@endif
	</div>
</div>