@extends('pms.backend.layouts.master-layout')
@php 
$linfo = $date1 = $date2 = "";
if(isset($selected_supplier->name)){
	$date1 = date('d-m-Y', strtotime($from_date));
	$date2 = date('d-m-Y', strtotime($to_date));
	$linfo = $selected_supplier->name;
}
@endphp
@section('title', 'Ledger of '.$linfo.' - '. $date1 .' to '. $date2.' Units:'. $get_units)
@section('page-css')
<style type="text/css">
	.list-unstyled .ratings {
		display: none;
	}
</style>
@include('yajra.css')
@endsection
@section('main-content')

<div class="main-content">
	<div class="main-content-inner">
		<div class="breadcrumbs ace-save-state" id="breadcrumbs">
			<ul class="breadcrumb">
				<li>
					<i class="ace-icon fa fa-home home-icon"></i>
					<a href="{{  route('pms.dashboard') }}">{{ __('Home') }}</a>
				</li>
				<li>
					<a href="#">PMS</a>
				</li>
				<li>
					<a href="#">Accounts</a>
				</li>
				<li class="active">{{__($title)}}</li>
				<li class="top-nav-btn">
				</li>
			</ul>
		</div>

		<div class="page-content">
			<div class="">
				<div class="panel panel-info">
					<div class="panel-body">
						<div class="row">
							<div class="col-md-12 mb-4">
								<form action="{{ url('pms/accounts/supplier-ledgers') }}" method="get" accept-charset="utf-8">
									<input type="hidden" id="unit_ids" name="unit_ids">
									<div class="row">
										<div class="col-md-2 col-sm-6">
											<p class="mb-1 font-weight-bold"><label for="from_date">{{ __('From Date')
													}}:</label></p>
											<div class="input-group input-group-md mb-3 d-">
												<input type="date" name="from_date" id="from_date"
													class="form-control rounded" aria-label="Large"
													aria-describedby="inputGroup-sizing-sm" required
													value="{{ $from_date }}">
											</div>
										</div>
										<div class="col-md-2 col-sm-6">
											<p class="mb-1 font-weight-bold"><label for="to_date">{{ __('To Date')
													}}:</label></p>
											<div class="input-group input-group-md mb-3 d-">
												<input type="date" name="to_date" id="to_date"
													class="form-control rounded" aria-label="Large"
													aria-describedby="inputGroup-sizing-sm" required
													value="{{ $to_date }}">
											</div>
										</div>

										<div class="col-md-2 col-sm-6">
											<p class="mb-1 font-weight-bold"><label for="to_date">Unit</label></p>
											<div class="input-group input-group-md mb-3 d-">
												<select id="unit_id" multiple class="form-control" onchange="getSelectedValues()">
													<option value="">Select</option>
													<option value="all">All</option>
													@foreach($units as $unit)
													<option value="{{ $unit->hr_unit_id }}" @if($unit_ids && in_array($unit->hr_unit_id, $unit_ids)) selected @endif>{{ $unit->hr_unit_short_name }}</option>
													@endforeach
												</select>
											</div>
										</div>

										<div class="col-md-3 col-sm-6">
											<p class="mb-1 font-weight-bold"><label for="supplier_id_and_type">{{ __('Supplier')
													}}:</label></p>
											<div class="input-group input-group-md mb-3 d-">
												<select name="supplier_id_and_type" id="supplier_id_and_type"
													class="form-control rounded">
													<option value="{{ null }}">{{ __('Select One') }}</option>
													@if(isset($chooseSuppliers[0]))
													@foreach($chooseSuppliers as $key => $supplier)
													<option value="{{ $supplier['id'].'_'.$supplier['supplier_type'] }}" {{
														$supplier_id_and_type==$supplier['id'].'_'.$supplier['supplier_type'] ? 'selected' : '' }}>{{
														$supplier['name'] }} {{ $supplier['code'] ? '('.$supplier['code'].')' : '' }}</option>
													@endforeach
													@endif
												</select>
											</div>
										</div>

										<div class="col-md-2 col-sm-6">
											<label for="coa">{{ __('Ledger')}}:</label>
											<select name="coa" id="coa" class="form-control rounded">
												<option value="{{ null }}">{{ __('Select One') }}</option>
												@foreach($ledgerHeads as $key => $ledgerHead)
												<option value="{{ $ledgerHead->coa_id }}" @if($coa == $ledgerHead->coa_id) selected @endif>[{{ $ledgerHead->coa->code }}] {{ $ledgerHead->coa->name }}</option>
												@endforeach
											</select>
										</div>

										<div class="col-md-1 col-sm-6">
											<p class="mb-1 font-weight-bold"><label for="searchRequisitonBtn"></label>
											</p>
											<div class="input-group input-group-md">
												<button class="btn btn-success rounded mt-8">
													<i class="las la-search"></i>
												</button>
												
												{{-- @if(count($ledgers) > 0)
													<a href="javascript:" class="btn btn-primary ml-2" id="excel_export">Excel</a>
													<a href="javascript:" class="btn btn-primary ml-2">PDF</a>
												@endif --}}
											</div>
										</div>
									</div>
								</form>
							</div>

							{{-- @if(isset($selected_supplier->name))
							<div class="col-md-12 mb-4">
								<h4 class="text-center">
									Ledger of <strong>{{ $selected_supplier->name }}</strong>
									&nbsp;&nbsp;|&nbsp;&nbsp;
									<strong>{{ date('F jS Y', strtotime($from_date)) }}</strong> to <strong>{{ date('F
										jS Y', strtotime($to_date)) }}</strong>
								</h4>
								<hr>
							</div>

							<div class="col-md-12 mb-4">
								@include('yajra.datatable', [
								'title' => 'Ledger of '.$selected_supplier->name.' | '.date('F jS Y',
								strtotime($from_date)).' to '.date('F jS Y', strtotime($to_date))
								])
							</div>
							@endif --}}

						</div>
						
						<div class="row">
							<div class="col-md-12 mb-4">
								<div class="table-responsive" id="exportable_table">
									@if(isset($selected_supplier->name))
									<table class="w-100 mb-4 border-bottom">
										<tr>
											<td colspan="8">
												<h3 class="text-center">
													Ledger of {{ $selected_supplier->name }} | Units: {{ $get_units }}<br>
													<small>{{ date('M d, Y', strtotime($from_date)) }} to {{ date('M d, Y', strtotime($to_date)) }}</small><br>
													
												</h3>
											</td>
										</tr>
									</table>
									@endif
									<table class="table table-bordered" id="table_data" style="width: 100% !important;">
										<thead>
											<tr class="text-center">
												<th>Sl</th>
												<th>Date</th>
												<th>Code</th>
												<th>Unit</th>
                                                <th>Source</th>
                                                <th>Reference</th>
												<th>Note</th>
												<th>Debit</th>
												<th>Credit</th>
												<th>Balance</th>
											</tr>
											<tr>
												<th></th>
												<th></th>
												<th></th>
												<th></th>
												<th></th>
												<th></th>
												<th class="text-right">Opening Balance</th>
												<th class="text-right">{{ $supplier_ob > 0 ? $supplier_ob : 0 }}</th>
												<th class="text-right">{{ $supplier_ob < 0 ? -$supplier_ob : 0 }}</th>
												<th class="text-right">{{ $supplier_ob < 0 ? -$supplier_ob : $supplier_ob }}</th>
											</tr>
										</thead>
										<tbody>
										@php $sl = 1; @endphp
										@foreach($ledgers as $keys => $ledger)
											<tr>
												<td>{{ $sl++ }}</td>
												<td>{{ $ledger->date }}</td>
												<td>
													@if($ledger->entry_id)
                                                    <a class="text-primary" onclick="getShortDetails($(this))" data-id="{{ $ledger->entry_id }}" data-entry-type="{{ $ledger->entry_type }}" data-code="{{ $ledger->code }}">
                                                        {{ $ledger->code }}
                                                    </a>
                                                    @endif
												</td>
												<td>{!! $ledger->unit !!}</td>
												<td>
													{{ $ledger->entry_id ? (JOURNAL_SOURCE[$ledger->subject_type] ?? null) : $ledger->entry_id }}
												</td>
												<td></td>
												<td style="text-align: left; overflow-wrap: break-word; word-break: break-word; vertical-align: top !important;">{{ $ledger->notes }}</td>
												<td class="text-right">{{ $ledger->debit }}</td>
												<td class="text-right">{{ $ledger->credit }}</td>
												<td class="text-right">{{ $ledger->cb > 0 ? $ledger->cb : '('. -$ledger->cb .')' }}</td>
											</tr>
										@endforeach
										</tbody>
										<tfoot>
											<tr>
												<th></th>
												<th></th>
												<th></th>
												<th></th>
												<th></th>
												<th></th>
												<th class="text-right">Total</th>
												<th class="text-right">{{ number_format($total_debit,2) }}</th>
												<th class="text-right">{{ number_format($total_credit,2) }}</th>
												<th class="text-right">
													@if($closing_balance > 0)
														{{ number_format($closing_balance, 2) }}
													@else
														({{ number_format(-$closing_balance, 2) }})
													@endif
												</th>
											</tr>
											<tr>
												<th></th>
												<th></th>
												<th></th>
												<th></th>
												<th></th>
												<th></th>
												<th class="text-right">Closing Balance</th>
												<th class="text-right">
													@if($closing_balance > 0)
														{{ number_format($closing_balance, 2) }}
													@endif
												</th>
												<th class="text-right">
													@if($closing_balance < 0)
														({{ number_format(-$closing_balance, 2) }})
													@endif
												</th>
												<th class="text-right"></th>
											</tr>
										</tfoot>
										{{-- 
										<tbody>
										@if(count($ledgers) > 0)
											@php
											$sl = 1;
											$total_debit = $total_credit = 0;
											$cl = 0;
											@endphp
											@foreach($ledgers as $keys => $ledger)
											@php											
											if($keys == 0){
												$cl = $supplier_ob + $ledger->debit - $ledger->credit;
											} else {
												$cl += $ledger->debit - $ledger->credit;
											}
											@endphp
											<tr>
												<td>{{ $sl++ }}</td>
												<td>{{ $ledger->date }}</td>
												<td class="text-center">
                                                    @if($ledger->entry_id)
                                                    <a class="text-primary" onclick="getShortDetails($(this))" data-id="{{$ledger->entry_id}}" data-entry-type="{{isset($ledger->entry->entryType) ? $ledger->entry->entryType->name : null}}" data-code="{{optional($ledger->entry)->code}}">
                                                        {{ optional($ledger->entry)->code }}
                                                    </a>
                                                    @endif
                                                </td>
												<td class="text-center">{{ $ledger->entry_id ? (JOURNAL_SOURCE[optional($ledger->entry)->subject_type] ?? null) : $ledger->entry_id }}</td>
												<td class="text-center">
                                                    @if($ledger->entry_id && $ledger->entry)
                                                        @php
                                                        // dd($ledger->entry->subject_type);
                                                        $data = $ledger->entry->json_details ? $ledger->entry->json_details : [];
                                                        $reference = [];
                                                        $reference = array_values(array_filter($data, function($item) {
                                                            return in_Array($item['key'],['BILL NO.','Bill No.','INVOICE NO.','B/L NO.','Invoice No','INVOICE NO.','Invoice No.']);
                                                        }));
                                                        $reference_no = isset($reference[0]['value']) ? $reference[0]['value'] : null;

                                                        $type = null;
                                                        if(in_array(optional($ledger->entry)->subject_type,['Bill Provision','Bill Payable','Bill Settlement','bill_vat_tax','bill_adjustment','supplier-payment','po-bill']))
                                                        {
                                                            $type = 'Bill No.';
                                                        }elseif (in_array(optional($ledger->entry)->subject_type,['supplier_payment_loan_creation', 'git_bank_acceptane_imp'])) {
                                                            $type = 'B/L No.';
                                                        }elseif (in_array(optional($ledger->entry)->subject_type,['mbmcomm.export_master', 'mbmcomm.cm_export_discounting_master','mbmcomm.cm_bank_advice_master'])) {
                                                            $type = 'Invoice No.';
                                                        }elseif (in_array(optional($ledger->entry)->subject_type,['Bill Vat & Tax'])) {
                                                            $type = 'Invoice No.';
                                                        }

                                                        @endphp
                                                        {{$type.' '.$reference_no}}
                                                    @endif
                                                </td>
												<td class="text-left">{{ $ledger->notes }}</td>
												<td class="text-right">{{ number_format($ledger->debit,2) }}</td>
												<td class="text-right">{{ number_format($ledger->credit,2) }}</td>
												<td class="text-right">
													{{ $cl > 0 ? number_format($cl,2) : number_format(-$cl,2) }}
												</td>
											</tr>
											@endforeach
										@else
											<tr>
												<th colspan="9" class="text-center text-danger">No Record Found</th>
											</tr>
										@endif
										</tbody>
										@php
										$cl_balance = $supplier_ob + $ledgers->sum('debit') - $ledgers->sum('credit');
										@endphp
										<tfoot>
											<tr>
												<th></th>
												<th></th>
												<th></th>
												<th></th>
												<th></th>
												<th class="text-right">Total</th>
												<th class="text-right">{{ number_format($ledgers->sum('debit'),2) }}</th>
												<th class="text-right">{{ number_format($ledgers->sum('credit'),2) }}</th>
												<th class="text-right">{{ number_format($cl_balance > 0 ? $cl_balance : -$cl_balance,2) }}</th>
											</tr>
											<tr>
												<th></th>
												<th></th>
												<th></th>
												<th></th>
												<th></th>
												<th class="text-right">Closing Balance</th>
												<th class="text-right">{{ $cl_balance > 0 ? number_format($cl_balance,2) : 0 }}</th>
												<th class="text-right">{{ $cl_balance < 0 ? number_format(-$cl_balance,2) : 0 }}</th>
												<th class="text-right"></th>
											</tr>
										</tfoot> --}}
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	@endsection

	@section('page-script')
	<script src="https://unpkg.com/xlsx/dist/xlsx.full.min.js"></script>
    <script type="text/javascript">
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
		$('#table_data').DataTable( {
			dom: 'Bfrtip',
			buttons: [
				'copyHtml5',
				'excelHtml5',
				'csvHtml5',
				'pdfHtml5'
			],
			searching: false, 
			paging: false, 
			info: false
		});
    });	
	
	$("#excel_export").click(function(e){
		var fileName = "Supplier Ledger";
		var fileType = "xlsx";
		var table_obj = document.getElementById("exportable_table");
		var wb = XLSX.utils.table_to_book(table_obj, {sheet: "Sheet JS"});
		return XLSX.writeFile(wb, null || fileName + "." + (fileType || "xlsx"));
	});

	$(document).on('click','#printBtn',function()
    {
        var base_url = window.location.origin;
        var print = new SimplePrint({
            styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/finance/journal.css"],
        });

        print.render(document.getElementById("printArea"));
    });

	function getShortDetails(element) {
		$.dialog({
			title: (element.attr('data-entry-type'))+" Voucher #"+(element.attr('data-code')),
			content: "url:{{ url('accounting/entries') }}/"+(element.attr('data-id'))+"?short-details",
			animation: 'scale',
			columnClass: 'col-md-12',
			closeAnimation: 'scale',
			backgroundDismiss: true
		});
	}
	function ShowTransactionSource(id) {
		$.dialog({
			title: 'Transaction Source',
			content: 'url:{{ url('accounting/entries') }}/'+id+'?source',
			animation: 'scale',
			columnClass: 'medium',
			closeAnimation: 'scale',
			backgroundDismiss: true,
		});
	}

	function getSelectedValues() {
		// Get the select element
		var select = document.getElementById('unit_id');  
		// Get all selected options
		var selectedOptions = Array.from(select.selectedOptions);		
		// Map the selected options to an array of their values
		var selectedValues = selectedOptions.map(option => option.value);
		// Display the selected values
		$("#unit_ids").val(selectedValues.join(','));
	};
    </script>
	@endsection


