<?php 
	function calculateTotalPo($cm_exp_entry1_po) {
		if(!empty($cm_exp_entry1_po)) {
			$total_po = 0;
			foreach($cm_exp_entry1_po as $po_key=>$eachPo) {
				$total_po += $eachPo->inv_qty*$eachPo->unit_price;
			}
		} else {
			$total_po = 0;
		}
		return $total_po;
	}
?>
<h4 class="section-head-h4">Invoice</h4>
<table class="table table-bordered table-striped">
    <thead>
    	<tr>
    		<th>Invoice No</th>
    		<th>Invoice Date</th>
    		<th>Buyer</th>
    		<th>Bank</th>
    		<th>Value</th>
    		<th>Transport <br>Doc Date</th>
    		<th>Realise Amount</th>
    		<th>Realise Date</th>
    		<th>Ex-Fty</th>
    		<th>Destination</th>
    		<th>ELC No.</th>
    		<th>Action</th>
    	</tr>
    </thead>
    <tbody>
    	@if(isset($masterDataList[0])) 
    		@php $count=0; @endphp   		
	    	@foreach($masterDataList as $k=>$masterData)
		    	
		    	@php $count++; @endphp 
			    	<tr id="master_{{ $masterData->id }}">
			    		<td>
			    			{{ $masterData->inv_no }}
			    		</td>
			    		<td>
			    			{{ $masterData->inv_date }}
			    		</td>
			    		<td>
			    			{{ $masterData->cm_exp_lc_entry['cm_sales_contract']['mr_buyer']['b_name'] }}
			    		</td>
			    		<td>
			    			{{ $masterData->cm_exp_lc_entry['cm_sales_contract']['cm_bank']['bank_name'] }}
			    		</td>
			    		<td>
			    			{{ calculateTotalPo($masterData->cm_exp_entry1_po) }}
			    		</td>
			    		<td>
			    			{{ $masterData['cm_exp_update2']['transp_doc_date'] }}
			    		</td>
			    		<td>
			    			{{ $masterData['cm_exp_reimburse']['reimburse_amount'] }}
			    		</td>
			    		<td>
			    			{{ $masterData['cm_exp_reimburse']['date'] }}
			    		</td>
			    		<td>
			    			{{ $masterData['cm_exp_update2']['ex_fty_date'] }}
			    		</td>
			    		<td>
			    			{{ $masterData['cm_port']['port_name'] }} 
			    		</td>
			    		<td>
			    			{{ $masterData->cm_exp_lc_entry['cm_sales_contract']['lc_contract_no'] }}
			    		</td>
			    		<td>
			    		@if(isset($masterData->cm_freight_charge_child->id))
							 <center style="color:#09880c;">Pass</center>
		    			@else
			    			<div class="checkbox">
								<label>
									<input name="form-field-checkbox" 
										   class="ace ace-checkbox-2 f-charge-select" 
										   id="masterbtn_{{ $masterData->id }}"
										   data-masterId="{{ $masterData->id }}"
										   data-rowkey="{{ $k+1 }}"
										   data-master="{{ $masterData }}"
										   data-totalpo="{{ calculateTotalPo($masterData->cm_exp_entry1_po) }}" 
										   type="checkbox">
									<span class="lbl"> </span>
								</label>
							</div>
		    			@endif

			    		</td>
			    	</tr>
			    
	    	@endforeach
	    	@if($count < 1)
		    	<tr class="text-center">
	    			<td colspan="14">No Data Found</td>
	    		</tr>
	    	@endif
    	@else
    		<tr class="text-center">
    			<td colspan="14">No Data Found</td>
    		</tr>
    	@endif
    </tbody>
</table>
{{-- hidden input filed (for same file no) --}}
<input type="hidden" name="cm_file_id" value="{{ isset($masterDataList[0])?$masterDataList[0]->cm_file->id:'' }}">
<div id="freight_master">
	<h4 class="section-head-h4">Freight Master</h4>
	<div class="col-sm-3">
		<label class="col-sm-4 control-label no-padding" for="freight_master_id" > ID<span style="color: red">&#42;</span> </label>
        <div class="col-sm-8">
            <input type="text" id="freight_master_id" name="freight_master_id" placeholder="" value="{{ rand(1,1000) }}" class="col-xs-12 form-control" readonly="readonly" />
        </div>
	</div>
	<div class="col-sm-3">
		<label class="col-sm-4 control-label no-padding" for="due_date" > Due Date<span style="color: red">&#42;</span> </label>
        <div class="col-sm-8">
            <input type="text" id="due_date" name="due_date" placeholder="Y-m-d" value="" class="col-xs-12 form-control datepicker" data-validation="required" />
        </div>
	</div>
	<div class="col-sm-3">
		<label class="col-sm-4 control-label no-padding" for="type" > Type<span style="color: red">&#42;</span> </label>
        <div class="col-sm-8">
            {{ Form::select("type", ['Freight' => 'Freight', 'Forwarding' => 'Forwarding'], null, ['class'=>'col-xs-12 form-control', 'id'=>'type', 'placeholder'=>'Select Type', 'data-validation'=>'required' ]) }}
        </div>
	</div>
	<div class="col-sm-6"></div>
</div>
<script>
	$('.datepicker').datetimepicker({
        showClose: true,
        showTodayButton: true,
        dayViewHeaderFormat: "YYYY MMMM", 
        format: "YYYY-MM-DD",
        minDate:false
    });
	function sumEach(inputClasss, totalInputID, setZero=false) {
		var fn_val = 0;
		$('input.'+inputClasss).each(function(){
			if(parseFloat($(this).val())) {
			    fn_val += parseFloat($(this).val());
			} else {
				if(setZero) {
					fn_val = 0;
				}
			}
		});
		$('#'+totalInputID).val(parseFloat(fn_val).toFixed(2));
	}
	// select freight charge
	$('.f-charge-select').on('click', function(e) {
		//e.preventDefault();
		var tr_id = $(this).attr('id');
		var master_data = $(this).data('master');
		var master_id = $(this).data('masterid');
		//console.log(master_id);
		var master_row_key = $(this).data('rowkey');
		var master_totalpo = $(this).data('totalpo');
		if(tr_id && $(this).is(":checked")) {
			$.ajax({
				url: '{{ url('commercial/export/ajax_freight_charge_loadtr') }}',
				type: 'POST',
				datatype: 'json',
				data: {'masterData': master_data, 'masterRowKey': master_row_key, 'masterTotalpo': master_totalpo },
				headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
				success: function (res) {
					$('#tableLastRow').before(res);
					sumEach('value', 'value_total');
					// count qty total
					sumEach('qty', 'qty_total');
					var child_tr_count = $('#child_table tbody tr').length;
					if(child_tr_count-1 == 1) {
						$('#freightChargeForm').css({'display': 'block'});
					}
					// remove last total tr
					$('#invoice_total').val(child_tr_count-1);
				}
			});
		}else{
			$('#child_'+master_id).remove();
			sumEach('value', 'value_total');
			sumEach('qty', 'qty_total');
			var child_tr_count = $('#child_table tbody tr').length;
			if(child_tr_count-1 == 1) {
				$('#freightChargeForm').css({'display': 'block'});
			}
			// remove last total tr
			$('#invoice_total').val(child_tr_count-1);
		}				
	});
</script>