@extends('commercial.layout')
@section('title', 'Export Fabric Consumption Entry')
@push('css')
	<style type="text/css">
		.divborder {
			border: 1px solid lightgray;
    		padding: 12px 0px;
		}
		.section_label {
		    background: aliceblue;
		}
		div.q-div:nth-child(odd){
			background: #f1f1f1;
		}
		.btn-group-xs>.btn, .btn-xs{
			padding-top: 2px !important;
			padding-bottom: 2px !important;
		}
		.control-label{vertical-align: middle;} 
	</style>
@endpush
@section('main-content')
	<div class="main-content">
	    <div class="main-content-inner">
	        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
	            <ul class="breadcrumb">
	                <li>
	                    <i class="ace-icon fa fa-home home-icon"></i>
	                    <a href="#"> Commercial </a>
	                </li>
	                <li>
	                    <a href="#"> Export </a>
	                </li>
	                <li class="active"> Export Fabric Consumption Entry </li>
	            </ul><!-- /.breadcrumb -->
	        </div>

	        <div class="page-content">
	            <!-- 1st ROW -->
	            <div class="row">
	                <!-- Display Erro/Success Message -->
	                @include('inc/message')
	                <div id="selectOne"></div>
	            </div>
	            <div class="panel panel-info">
	             	<div class="panel-heading page-headline-bar">
		             	<h5> Export Fabric Consumption Entry 
		             		<a href="{{ url('commercial/export/expFabricConsEntry_list') }}" class="btn btn-primary btn-sm" role="button" rel='tooltip' data-tooltip-location='left' style="padding:3px 5px;z-index:100;" data-tooltip='Export Fabric Consumption List' aria-disabled="true"><i class="fa fa-list"></i> 
		             		</a>
		             	</h5> 
	             	</div>
	             	<div class="panel-body">
		                <form action="{{ url('commercial/export/expFabricConsEntry_save') }}" method="post">
		                	{{ csrf_field() }}
							<div class="row">
								<br>
								{{-- hidden field --}}
								<input type="hidden" name="cm_exp_data_entry_1_id" id="cm_exp_data_entry_1_id" value="">
								<div class="col-sm-3">
		                			<div class="form-group">
		                                <label class="col-sm-3 control-label no-padding" for="cm_file_id" > FIle No</label>
		                                <div class="col-sm-9">
		                                {{ Form::select("cm_file_id", $fileList, null, ['class'=>'col-xs-12 form-control', 'id'=>'cm_file_id', 'placeholder'=>'Select File No']) }}
		                            	</div>
		                            </div>
		                    	</div>
								<div class="col-sm-3">
		                			<div class="form-group">
		                                <label class="col-sm-4 control-label no-padding" for="hr_unit" > Unit</label>
		                                <div class="col-sm-8">
		                                {{ Form::select("hr_unit", $unitIdList, null, ['class'=>'col-xs-12 form-control', 'id'=>'hr_unit', 'placeholder'=>'Select Unit']) }}
		                            	</div>
		                            </div>
		                    	</div>
		                    	<div class="col-sm-3">
		                			<div class="form-group">
		                                <label class="col-sm-3 control-label no-padding" for="invoice_no" >Invoice No</label>
		                                <div class="col-sm-9">
		                                {{ Form::select("invoice_no", $invoicNoList, null, ['class'=>'col-xs-12 form-control', 'id'=>'invoice_no', 'placeholder'=>'Select Invoice No']) }}
		                            	</div>
		                            </div>
		                    	</div>
		                    	<div class="col-sm-3">
		                			<div class="form-group">
		                                <label class="col-sm-3 control-label no-padding" for="inv_date" >Invoice Date</label>
		                                <div class="col-sm-9">
		                                	<input type="text" id="inv_date" placeholder="" value="" class="col-xs-12 form-control" readonly="readonly" />
		                            	</div>
		                            </div>
		                    	</div>
		                    </div>

		                    <hr>
		                	<div class="row col-sm-12" id="export_fabric_cons_entry_form" >
		                		<div class="col-sm-12 q-div" id="row1" style="padding: 5px 0;">
		                			<div class="col-sm-3">
			                			<div class="form-group">
			                                <label class="col-sm-5 control-label no-padding" for="inv_qty" > <!-- <i class="fa fa-square-o"></i> --> Quantity </label>
			                                <div class="col-sm-7">
			                                	<input type="text" id="inv_qty" placeholder="" value="" class="col-xs-12 form-control" readonly="readonly" />
			                            	</div>
			                            </div>
			                    	</div>
			                    	<div class="col-sm-3">
			                			<div class="form-group">
			                                <label class="col-sm-5 control-label no-padding" for="consumption" >Consumption </label>
			                                <div class="col-sm-7">
			                                	<input type="text" name="consumption[]" placeholder="" value="" class="col-xs-12 form-control"/>
			                            	</div>
			                            </div>
			                    	</div>
			                    	<div class="col-sm-3">
			                			<div class="form-group">
			                                <label class="col-sm-5 control-label no-padding" for="fabric_qty" >Fabric Qty</label>
			                                <div class="col-sm-7">
			                                	<input type="text" name="fabric_qty[]" placeholder="" value="" class="col-xs-12 form-control"/>
			                            	</div>
			                            </div>
			                    	</div>
			                    	<div class="col-sm-2">
			                			<div class="form-group">
			                                <label class="col-sm-3 control-label no-padding" for="uom" >UOM</label>
			                                <div class="col-sm-9">
			                                {{ Form::select("uom[]", $uom, null, ['class'=>'col-xs-12 form-control', 'placeholder'=>'Select UOM']) }}
			                            	</div>
			                            </div>
			                    	</div>
			                    	<div class="col-sm-1 pull-right" style="text-align:center;">
										<button type="button" class="btn btn-success btn-xs plus-btn">+</button>
			                    	</div>
		                		</div>
	                		</div>
		                	<div class="col-sm-offset-8 col-sm-2 pull-right" id="buttonSection" style="display: none;">
	                			<button class="btn btn-info btn-sm">Save</button>
	                		</div>
		                </form>
	             		
	             	</div>
	         	</div>
	            
	        </div><!-- /.page-content -->
	    </div>
	</div>
@push('js')
	<script type="text/javascript">

		$('.plus-btn').on('click', function() {
			$.ajax({
				url: '{{ url('commercial/export/expFabricConsEntry_fetchrow') }}',
				type: 'get',
				datatype: 'json',
				headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
				success: function (res) {
					if(res) {
						$('#export_fabric_cons_entry_form').append(res);
					} else {
						console.log('error occured');
					}
				}
			})
		});

		// onchange three section
		$('#cm_file_id, #invoice_no, #hr_unit').on('change', function() {
			var invoice_no = $('#invoice_no').val();
			var hr_unit = $('#hr_unit').val();
			var cm_file_id = $('#cm_file_id').val();
			if(invoice_no != '' && hr_unit != '' && cm_file_id != '') {
				$('#buttonSection').show();
				$.ajax({
					url: '{{ url('commercial/export/expFabricConsEntry_fetchinvdate_qty') }}',
					type: 'POST',
					datatype: 'json',
					data: {'file_id': cm_file_id, 'unit_id': hr_unit, 'invoice_no': invoice_no},
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					success: function (res) {
						if(res.status) {
							$('#inv_qty').val(res.entry1_po_sum);
							$('#cm_exp_data_entry_1_id').val(res.entry_1_data.id);
							$('#inv_date').val(res.entry_1_data.inv_date);
						} else {
							console.log('error occured');
						}
					}
				});

				$.ajax({
					url: "{{ url('commercial/export/export_fabric_cons_list') }}",
					type: 'POST',
					datatype: 'json',
					data: {'invoice_no': invoice_no},
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					success: function (res) {
						if(res.status) {
							$('#inv_date').val(res.entry_1_data.inv_date);
						} else {
							console.log('error occured');
						}
					}
				});
			} else {
				$('#buttonSection').hide();
				$('#multirowDiv').html('');
			}
		});

		$('#cm_file_id').on('change', function() {
			$.ajax({
				url: '{{ url('commercial/export/expFabricConsEntry_fetchunitinvoice') }}',
				type: 'POST',
				datatype: 'json',
				data: {'file_id': $(this).val()},
				headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
				success: function (res) {
					if(res.status) {
						$('#hr_unit').html(res.hr_unit);
						$('#invoice_no').html(res.invoice);
					} else {
						console.log('error occured');
					}
				}
			})
		});


		$(document).ready(function(){
		  var file = "@isset($_GET['file']){{$_GET['file']}}@endisset";
		  var unit = "@isset($_GET['unit']){{$_GET['unit']}}@endisset";
		  var invoice = "@isset($_GET['invoice']){{$_GET['invoice']}}@endisset";
		  if(file != '' && invoice != '' && invoice  != ''){
		    $('#cm_file_id').val(file);

		    $.ajax({
				url: '{{ url('commercial/export/expFabricConsEntry_fetchunitinvoice') }}',
				type: 'POST',
				datatype: 'json',
				data: {'file_id': file },
				headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
				success: function (res) {
					if(res.status) {
						$('#hr_unit').html(res.hr_unit);
						$('#hr_unit').val(unit)
						$('#invoice_no').html(res.invoice);
						$('#invoice_no').val(invoice);
					} else {
						console.log('error occured');
					}
				}
			});

			$.ajax({
					url: '{{ url('commercial/export/expFabricConsEntry_fetchinvdate_qty') }}',
					type: 'POST',
					datatype: 'json',
					data: {'file_id': file, 'unit_id': unit, 'invoice_no': invoice},
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					success: function (res) {
						if(res.status) {
							$('#inv_qty').val(res.entry1_po_sum);
							$('#cm_exp_data_entry_1_id').val(res.entry_1_data.id);
							$('#inv_date').val(res.entry_1_data.inv_date);
						} else {
							console.log('error occured');
						}
					}
				});

				$.ajax({
					url: "{{ url('commercial/export/export_fabric_cons_list') }}",
					type: 'POST',
					datatype: 'json',
					data: {'invoice_no': invoice},
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					success: function (res) {
						if(res.status) {
							$('#inv_date').val(res.entry_1_data.inv_date);
						} else {
							console.log('error occured');
						}
					}
				});
		  }
		});

	</script>
@endpush
@endsection
