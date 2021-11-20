<div class="row">
	<div class="space-10"> </div>
	<div class="col-sm-12" >
		<div class="widget-box transparent">
			<div class="widget-header widget-header-small header-color-blue2">
				<h4 class="widget-title smaller">
					<i class="ace-icon fa fa-ship bigger-100"></i>
					Shipment History 
				</h4>
			</div>
			<div class="widget-body">
				<div class="widget-main">
					<br>
					<table class="table table-bordered table-striped">
						<thead>
							<tr>
								<th>Invoice No</th>
								<th>L/C No</th>
								<th>File No</th>
								<th>Bank</th>
								<th>Transport Doc. No</th>
								<th>Invoice Date</th>
								<th>Quantity</th>
							</tr>
						</thead>
						<tbody>
							@if(count($shipment)>0)
								@foreach($shipment as $ship)
								<tr>
									<td>{{$ship->invoice_no}}</td>
									<td>{{$ship->lc_no}}</td>
									<td>{{$ship->file_no}}</td>
									<td>{{$ship->bank_name}}</td>
									<td>{{$ship->transp_doc_no1}}</td>
									<td>{{$ship->invoice_date}}</td>
									<td>{{$ship->shipped_qty}}</td>
								</tr>
								@endforeach
							@else
								<tr><td class="center" colspan="7">No Shipment</td></tr>
							@endif
							
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>