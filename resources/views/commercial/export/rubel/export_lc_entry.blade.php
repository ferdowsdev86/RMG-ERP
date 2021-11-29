@extends('commercial.layout')
@section('title', 'Export L/C Update 5')
@push('css')
	<style type="text/css">
		.section_label {
		    background: aliceblue;
		}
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
	                <li class="active"> Export L/C Entry Update  5 </li>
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
	             		<h5> Export L/C Entry Update  5 
	             			<a href="{{ url('commercial/export/exportLcEntry_list') }}" class="btn btn-primary btn-sm pull-right" role="button" rel='tooltip' data-tooltip-location='left' data-tooltip='Export L/C Entry Update  5 List' aria-disabled="true">
	             				<i class="fa fa-list"></i> 
	             			</a>

	             		</h5> 
	             	</div>
	             	<div class="panel-body">
		                <form class="form-horizontal" role="form" action="{{ url('commercial/export/exportLcEntry_save') }}" method="post">
		                	{{ csrf_field() }}
							<!-- <div class="row"> -->
			                    <div class="col-sm-4">
		                			<div class="form-group">
		                                <label class="col-sm-4 control-label no-padding" for="invoice_no" > Invoice No <span style="color: red">&#42;</span></label>
		                                <div class="col-sm-8">
		                                {{ Form::select("invoice_no", $invoicNoList, null, ['class'=>'col-xs-12 form-control', 'id'=>'invoice_no', 'placeholder'=>'Select Invoice No', 'required'=>'required']) }}
		                            	</div>
		                            </div> 
		                			<div class="form-group">
		                                <label class="col-sm-4 control-label no-padding" for="hr_unit" > Unit <span style="color: red">&#42;</span></label>
		                                <div class="col-sm-8">
		                                {{ Form::select("hr_unit", $unitIdList, null, ['class'=>'col-xs-12 form-control', 'id'=>'hr_unit', 'placeholder'=>'Select Unit', 'required'=>'required']) }}
		                            	</div>
		                            </div>
		                            <div class="form-group">
		                            	<center>

				                			<button class="btn btn-info btn-sm" type="button" id="valueSearch">
				                                 Search
				                            </button>
		                            		
		                            	</center>
		                            </div>
		                    	</div>
		                    	<div class="col-sm-8" style="border-left:1px solid #d1d1d1;">
		                    		<div class="col-sm-2"></div>
		                    		<div class="col-sm-8" id="export_lc_entry_form">
		                    			
		                    		</div>
		                    	</div>
		                    <!-- </div> -->
		                	<div id="demo" class="row" style="display:none;" disabled="disabled">
		                		
		                		
		                	</div>
		                </form>	             		
	             	</div>
	         	</div>
	        </div>
        </div><!-- /.page-content -->
    </div>
	
@push('js')	
	<script type="text/javascript">
	 
	
$(document).ready(function(){
	var demo = '<div class="form-group">'+
			        '<label class="col-sm-4 control-label no-padding" for="bank_sub_date" > Bank Submission Date</label>'+
			        '<div class="col-sm-8">'+
			            '<input type="text" id="bank_sub_date" name="bank_sub_date" placeholder="Y-m-d"  class="col-xs-12 form-control datepicker"/>'+
			        '</div>'+
			    '</div>'+
			    '<div class="form-group">'+
			        '<label class="col-sm-4 control-label no-padding" for="courier_name" > Courier Name (Bank)</label>'+
			        '<div class="col-sm-8">'+
			            '<input type="text" id="courier_name" name="courier_name" placeholder=""  class="col-xs-12 form-control"/>'+
			        '</div>'+
			    '</div>'+
			    '<div class="form-group">'+
			        '<label class="col-sm-4 control-label no-padding" for="courier_no" > Courier No (Bank)</label>'+
			        '<div class="col-sm-8">'+
			            '<input type="text" id="courier_no" name="courier_no" placeholder="" class="col-xs-12 form-control"/>'+
			        '</div>'+
			    '</div>'+
			    '<div class="form-group">'+
			       ' <label class="col-sm-4 control-label no-padding" for="courier_date" > Courier Date</label>'+
			        '<div class="col-sm-8">'+
			            '<input type="text" id="courier_date" name="courier_date" placeholder="Y-m-d"  class="col-xs-12 form-control datepicker"/>'+
			        '</div>'+
			    '</div>'+
			    '<div class="form-group">'+
			        '<label class="col-sm-4 control-label no-padding" for="bill_no" > Bill No</label>'+
			        '<div class="col-sm-8">'+
			            '<input type="text" id="bill_no" name="bill_no" placeholder=""  class="col-xs-12 form-control" />'+
			        '</div>'+
			    '</div>'+
			    '<div class="form-group">'+
			        '<label class="col-sm-4 control-label no-padding" for="negotiation_date" > Nagotiation Date</label>'+
			        '<div class="col-sm-8">'+
			            '<input type="text" id="negotiation_date" name="negotiation_date" placeholder="Y-m-d"  class="col-xs-12 form-control datepicker"/>'+
			        '</div>'+
			    '</div>'+
			    '<div class="form-group">'+
			        '<label class="col-sm-4 control-label no-padding" for="exp_proceed_rcv_date" > Export Proceed Rcv Date</label>'+
			        '<div class="col-sm-8">'+
			            '<input type="text" id="exp_proceed_rcv_date" name="exp_proceed_rcv_date" placeholder="Y-m-d"  class="col-xs-12 form-control datepicker"/>'+
			        '</div>'+
			    '</div>'+
			    '<div class="form-group">'+
			       ' <label class="col-sm-4 control-label no-padding" for="type_discrepancy" > Type of Discrepancy</label>'+
			        '<div class="col-sm-8">'+
			           ' <input type="text" id="type_discrepancy" name="type_discrepancy" placeholder=""  class="col-xs-12 form-control"/>'+
			        '</div>'+
			    '</div>';
	var unit_id = "@isset($_GET['unit']){{$_GET['unit']}}@endisset";
	var invoice = "@isset($_GET['invoice']){{$_GET['invoice']}}@endisset";
	if(unit_id != '' && invoice != ''){
		console.log(unit_id);
		$('#invoice_no').val(invoice);
		$('#hr_unit').val(unit_id);
		$.ajax({
			url: "{{ url('commercial/export/exportLcEntry_fetchentryform') }}",
			type: 'POST',
			datatype: 'json',
			data: {'invoice_no': invoice, 'hr_unit': unit_id},
			headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
			success: function (res) {
				if(res.status) {
					$('#export_lc_entry_form').html(res.render);
					$('#export_lc_entry_form').addClass('divborder');
				} else {
					
					console.log('error occured');
				}
			}
		});
		
	}else{
		$('#export_lc_entry_form').html(demo);
	}



		function ajax_loader_fn() {
			var loaderPath = "{{asset('assets/rubel/img/loader.gif')}}";
			$("#export_lc_entry_form").html('<div class="loader-cycle text-center"><img src="'+loaderPath+'" /></div>');
			$('html, body').animate({
	            scrollTop: $("#export_lc_entry_form").offset().top
	        }, 2000);
		}

		$('#valueSearch').on('click', function() {
			var invoice_no = $('#invoice_no').val();
			var hr_unit = $('#hr_unit').val();
			if(invoice_no != '' && hr_unit != '') {
				$('#selectOne').html('');

				ajax_loader_fn();
				setTimeout(() => {
					$.ajax({
						url: "{{ url('commercial/export/exportLcEntry_fetchentryform') }}",
						type: 'POST',
						datatype: 'json',
						data: {'invoice_no': invoice_no, 'hr_unit': hr_unit},
						headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
						success: function (res) {
							if(res.status) {
								$('#export_lc_entry_form').html(res.render);
								$('#export_lc_entry_form').addClass('divborder');
							} else {
								console.log('error occured');
							}
						}
					});
				}, 1000);
			} else {
				$('#export_lc_entry_form').html(demo);
				var html = '<div class="alert alert-danger alert-dismissible" role="alert">';
				html += '<button type="button" class="close" data-dismiss="alert" aria-label="Close">';
				html += '<span aria-hidden="true">&times;</span></button>Please select all option';
				html += '</div>';
				$('#selectOne').html(html);
			}
		});
		{{-- file_id onchange --}}
		$('#invoice_no').on('change', function() {
			//console.log($('#invoice_no').val());
			$('#export_lc_entry_form').html(demo);
			$.ajax({
				url: "{{ url('commercial/export/exportLcEntry_fetchunit') }}",
				type: 'POST',
				datatype: 'json',
				data: {'invoice_no': $(this).val()},
				headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
				success: function (res) {
					if(res.status) {
						$('#hr_unit').html(res.hr_unit);
						console.log(res.hr_unit);
					} else {
						console.log('error occured');
					}
				}
			})
		});

});
</script>
@endpush
@endsection