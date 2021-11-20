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
	$incentive_ref = rand(1,1000);
?>
<h4 class="section-head-h4">Invoice</h4>
<table class="table table-bordered">
    <thead>
    	<tr>
    		<th>Invoice No</th>
    		<th>Invoice Date</th>
    		<th>Buyer</th>
    		<th>Bank</th>
    		<th>Value</th>
    		<th>Transport Doc Date</th>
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
	    	@foreach($masterDataList as $k=>$masterData)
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
	    			@if(isset($masterData->cm_cash_incentive_child->id))
						 <center style="color:#09880c;">Pass</center>
	    			@else
		    			<div class="checkbox">
							<label>
								<input name="form-field-checkbox" 
									   class="ace ace-checkbox-2 ci-charge-select" 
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
    	@else
    		<tr class="text-center">
    			<td colspan="14">No Data Found</td>
    		</tr>
    	@endif
    </tbody>
</table>
{{-- hidden input filed (for same file no) --}}
<input type="hidden" name="cm_file_id" value="{{ isset($masterDataList[0])?$masterDataList[0]->cm_file->id:'' }}">
<div id="cash_incentive">
	<h4 class="section-head-h4">Incentive Status</h4>
	<div class="col-sm-3">
		<label class="col-sm-4 control-label no-padding" for="incentive_ref" > Incentive Ref:<span style="color: red">&#42;</span> </label>
        <div class="col-sm-8">
            <input type="text" id="incentive_ref" name="incentive_ref" placeholder="" value="{{ $incentive_ref }}" class="col-xs-12 form-control" readonly="readonly" />
        </div>
	</div>
	<div class="col-sm-3">
		<label class="col-sm-4 control-label no-padding" for="unit" > Unit<span style="color: red">&#42;</span> </label>
        <div class="col-sm-8">
            <input type="text" id="unit" placeholder="" value="{{ isset($masterDataList[0])?$masterDataList[0]->cm_file->hr_unit:'' }}" class="col-xs-12 form-control" readonly="readonly" />
        </div>
	</div>
	<div class="col-sm-3">
		<label class="col-sm-4 control-label no-padding" for="incentive_percent" > Incentive Per: <span style="color: red">&#42;</span> </label>
        <div class="col-sm-8">
            <input type="text" id="incentive_percent" name="incentive_percent" placeholder="" value="" class="col-xs-12 form-control" data-validation="required" />
        </div>
	</div>
	<div class="col-sm-3">
		<label class="col-sm-4 control-label no-padding" for="bgmea_cert_date" > BGMEA Certificate Rcv Date: <span style="color: red">&#42;</span> </label>
        <div class="col-sm-8">
            <input type="text" id="bgmea_cert_date" name="bgmea_cert_date" placeholder="" value="" class="col-xs-12 form-control datepicker" data-validation="required" />
        </div>
	</div>
	<div class="col-sm-3">
		<label class="col-sm-4 control-label no-padding" for="bank_subm_date" > Bank Submit Date: <span style="color: red">&#42;</span> </label>
        <div class="col-sm-8">
            <input type="text" id="bank_subm_date" name="bank_subm_date" placeholder="" value="" class="col-xs-12 form-control datepicker" data-validation="required" />
        </div>
	</div>
	<div class="col-sm-3">
		<label class="col-sm-4 control-label no-padding" for="bank_cert_date" > Bank Certificate Rcv Date: <span style="color: red">&#42;</span> </label>
        <div class="col-sm-8">
            <input type="text" id="bank_cert_date" name="bank_cert_date" placeholder="" value="" class="col-xs-12 form-control datepicker" data-validation="required" />
        </div>
	</div>
	<div class="col-sm-3">
		<label class="col-sm-4 control-label no-padding" for="resp_person" > Responsible Person: <span style="color: red">&#42;</span> </label>
        <div class="col-sm-8">
            <input type="text" id="resp_person" name="resp_person" placeholder="" value="" class="col-xs-12 form-control" data-validation="required" />
        </div>
	</div>
	<div class="col-sm-3">
		<label class="col-sm-4 control-label no-padding" for="act_credit_date" > Actual Credit Date: <span style="color: red">&#42;</span> </label>
        <div class="col-sm-8">
            <input type="text" id="act_credit_date" name="act_credit_date" placeholder="" value="" class="col-xs-12 form-control datepicker" data-validation="required" />
        </div>
	</div>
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
			if(parseInt($(this).val())) {
			    fn_val += parseInt($(this).val());
			} else {
				if(setZero) {
					fn_val = 0;
				}
			}
		});
		$('#'+totalInputID).val(fn_val);
	}
	// change incentive percentage
	$('#incentive_percent').on('change',function() {
		var total_multi_rim 	= $('#total_multi_rim').val();
		var incentive_percent 	= $(this).val();
		$('#incentive_value').val(total_multi_rim*incentive_percent);
	});
	// select cash incentive
	$('.ci-charge-select').on('click', function() {
		var tr_id = $(this).attr('id');
		var master_data = $(this).data('master');
		var master_incentiveref = $(this).data('incentiveref');
		var master_id = $(this).data('masterid');
		if(tr_id && $(this).is(":checked")) {
			$.ajax({
				url: '{{ url('commercial/export/ajax_cash_incentive_loadtr') }}',
				type: 'POST',
				datatype: 'json',
				data: {'masterData': master_data, 'masterIncentiveref': master_incentiveref },
				headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
				success: function (res) {
					$('#tableLastRow').before(res);
					// count rim value total
					sumEach('rim_value', 'total_multi_rim');

					var inc_per   = 0;
					var total_rim = $('#total_multi_rim').val();
					inc_per   	  = $('#incentive_percent').val();
					// caculate incentive value (rim*incentive per)
					$('#incentive_value').val(total_rim*inc_per);
					// count incoive total
					var child_tr_count = $('#child_table tbody tr').length;
					// remove last total tr
					$('#incentive_total').val(child_tr_count-1);
					// show child table if tr 1
					if(child_tr_count-1 == 1) {
						$('#cashIncentiveForm').css({'display': 'block'});
					}
				}
			});
		}else{
			$('#child_'+master_id).remove();
			sumEach('rim_value', 'total_multi_rim');

			var inc_per   = 0;
			var total_rim = $('#total_multi_rim').val();
			inc_per   	  = $('#incentive_percent').val();
			// caculate incentive value (rim*incentive per)
			$('#incentive_value').val(total_rim*inc_per);
			// count incoive total
			var child_tr_count = $('#child_table tbody tr').length;
			// remove last total tr
			$('#incentive_total').val(child_tr_count-1);
			// show child table if tr 1
			if(child_tr_count-1 == 1) {
				$('#cashIncentiveForm').css({'display': 'block'});
			}

		}				
	});
</script>