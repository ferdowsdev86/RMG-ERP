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

	div#body_area > table, tr, td,th, td {
	    border: 1px solid darkgrey;
	    border-collapse: collapse;
	    text-align: left !important;
	}
	div#full_body_area {
	    /*border: 1px solid lightgray;*/
	    padding: 5px;
	}
	td,th {
	    padding: 5px;
	}
</style>
<div id="full_body_area">
	<div id="header_area">
		<h2 style="margin-bottom: 0px; ">MBM Garments Ltd.</h2>
		<h4 style="margin-top: 0px;">{{$title}}</h4>
	</div>
		<h5 style="margin-top: 0px; text-align: right;">Printed on : {{ date('Y-m-d') }}</h5>
	<div id="body_area">
		<table style="width: 80%; margin-left: 10%">
			<thead>
				<tr>
					<th>S.N.</th>
					<th>Buyer Name</th>
					<th>Total Salescontract</th>
					<th>Total Value</th>
				</tr>
			</thead>
			<tbody>
				<?php $sl = 1; ?>
				@foreach($total_buyers as $buyer)
					<tr>
						<td><?php echo $sl++; ?></td>
						<td>{{$buyer['b_name']}}</td>
						<td>{{$buyer['total_sc'][0]['total_sc']}}</td>
						<td>{{ !empty($buyer['total_sc'][0]['total_value']) ? $buyer['total_sc'][0]['total_value'] : 0 }}</td>
					</tr>
				@endforeach
			</tbody>
		</table>
	</div>
</div>