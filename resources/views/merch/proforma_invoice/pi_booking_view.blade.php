@extends('merch.layout')
@section('title', 'Performa Invoice View')
@section('main-content')
@push('css')
<style type="text/css">
td input[type=text], input[type=number], .text-custom-style {
    color: #000;
    font-weight: bold;
    text-align: center;
    border: navajowhite;
    cursor: default;
}
select.input-sm {
    border-radius: 0;
    font-weight: 400;
    margin:0 !important;
    height: 25px!important;
}
input.ship-date {
    border-radius: 0;
    font-weight: 400 !important;
    margin:0 !important;
    height: 25px!important;
    border: 1px solid #d1d1d1 !important;
}
.ship-date{width: 120px!important;}
input[type=number]{border:1px solid #d1d1d1;}
.sum-tfoot{
	text-align: center;
}
.sum-tfoot td{
	font-size: 12px!important;
	font-weight: bold;
}


.border-right-none{
    border-right-style: hidden !important;
}

.border-left-none{
    border-right-style: hidden !important;
}

.border-bottom-none{
    border-bottom-style: hidden !important;
}
td.vertical-align-center,th.vertical-align-center{
    padding: 1px 1px!important;
    font-size: 10px!important;
    text-align: center;
}
</style>
@endpush

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Proforma Invoice </a>
                </li>
                <li class="top-nav-btn">
                    <button class="btn btn-xs btn-primary pull-right hidden-print" onclick="printDivStyleProfile()"
                        style="border-radius: 5px;"><span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                        Print
                    </button>
                </li>
            </ul><!-- /.breadcrumb -->
        </div>

        <div class="page-content">
            <!-- Display Erro/Success Message -->
            @include('inc/message')

                <!-- 1st ROW -->
                <div class="row">
                    <div class="col-sm-12 ">

                    	<div class="panel panel-info">
			                <div class="panel-heading page-headline-bar"><h5> Proforma Invoice</h5> </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="panel-body">
                                        <table class="table table-bordered">
                                            <tr class="border-bottom-none">
                                                <th class="border-right-none">Unit</th>
                                                <td class="border-left-none">: {{ $unitList[$piMaster->unit_id]??'' }}</td>
                                                <th class="border-right-none">Pi No</th>
                                                <td class="">: {{ $piMaster->pi_no??'' }}</td>
                                            </tr>
                                            <tr class="border-bottom-none">
                                                <th class="border-right-none">Buyer</th>
                                                <td class="border-left-none">: {{ $buyerList[$piMaster->mr_buyer_b_id]??'' }}</td>
                                                <th class="border-right-none">Pi Qty</th>
                                                <td>: {{ $piMaster->total_pi_qty??'' }}</td>
                                            </tr>
                                            <tr class="border-bottom-none">
                                                <th class="border-right-none">Supplier</th>
                                                <td class="border-left-none">: {{ $piDetails[0]->sup_name??'' }}</td>
                                                <th class="border-right-none">Status</th>
                                                <td>: {{ $piMaster->pi_status??'' }}</td>
                                            </tr>
                                            <tr>
                                                <th class="border-right-none">Category</th>
                                                <td class="border-left-none">: {{ $piMaster->pi_category??'' }}</td>
                                                <th class="border-right-none">Ship Mode</th>
                                                <td>: {{ $piMaster->ship_mode??'' }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>


	                    </div>
                    </div>
                </div>

                <div class="panel panel-info" id="aaa">
	                <div class="panel-heading page-headline-bar"><h5> BOM'S</h5> </div>
	                <div class="panel-body" style="padding-bottom: 20px; padding-top: 20px;">
		                <!-- 2nd ROW -->
		                <div class="row">
		                    <!-- ORDERS -->
		                    <div class="col-sm-12 table-responsive">
		                        <table class="table table-bordered table-striped" id="boms_table" >
		                            <thead>
		                                <tr>
											<th class="vertical-align-center">Booking Reference</th>
											<th class="vertical-align-center">Main Category</th>
											<th class="vertical-align-center">Item</th>
											<th class="vertical-align-center">Article</th>
											<th class="vertical-align-center">Supplier</th>
											<th class="vertical-align-center">Consumption <br>
                                            & Extra (%)</th>
											<th class="vertical-align-center">Uom</th>
											<th class="vertical-align-center">Unit Price</th>
											<th class="vertical-align-center">Color</th>
											<th class="vertical-align-center">Size</th>
		                                    <th class="vertical-align-center">Currency</th>
		                                    <th class="vertical-align-center">Booking Qty</th>
		                                    <th class="vertical-align-center">PI Qty</th>
		                                    <th class="vertical-align-center">PI Value</th>
		                                    <th class="vertical-align-center">Shipment&nbsp;Date</th>
										</tr>
		                            </thead>
		                            {{-- fabric category --}}
		                            <tbody id="supplier_order_item_list">
		                            	@foreach ($piDetails as $pi)
                                            <tr>
                                                <td class="vertical-align-center">{{ $pi->booking_id??'' }}</td>
                                                <td class="vertical-align-center">{{ $pi->mcat_name??'' }}</td>
                                                <td class="vertical-align-center">{{ $pi->item_name??'' }}</td>
                                                <td class="vertical-align-center">{{ $pi->art_name??'' }}</td>
                                                <td class="vertical-align-center">{{ $pi->sup_name??'' }}</td>
                                                <td class="vertical-align-center">{{ $pi->consumption??'' }}</td>
                                                <td class="vertical-align-center">{{ $pi->uom??'' }}</td>
                                                <td class="vertical-align-center">{{ $pi->booking_unit_price??'' }}</td>
                                                <td class="vertical-align-center">{{ $pi->clr_name??'' }}</td>
                                                <td class="vertical-align-center">{{ $pi->size??'' }}</td>
                                                <td class="vertical-align-center">{{ $pi->currency??'' }}</td>
                                                <td class="vertical-align-center
                                                    @if($pi->mcat_name == 'Fabric')
                                                        fab_booking_qty
                                                    @elseif ($pi->mcat_name == 'Sewing Accessories')
                                                    sw_booking_qty
                                                    @elseif ($pi->mcat_name == 'Finishing Accessories')
                                                    fin_booking_qty
                                                    @endif
                                                    ">{{ $pi->booking_qty??'' }}</td>
                                                <td class="vertical-align-center
                                                    @if($pi->mcat_name == 'Fabric')
                                                        fab_pi_qty
                                                    @elseif ($pi->mcat_name == 'Sewing Accessories')
                                                        sw_pi_qty
                                                    @elseif ($pi->mcat_name == 'Finishing Accessories')
                                                        fin_pi_qty
                                                    @endif
                                                    ">{{ $pi->pi_qty??'' }}</td>
                                                <td class="vertical-align-center
                                                    @if($pi->mcat_name == 'Fabric')
                                                        fab_pi_value
                                                    @elseif ($pi->mcat_name == 'Sewing Accessories')
                                                        sw_pi_value
                                                    @elseif ($pi->mcat_name == 'Finishing Accessories')
                                                        fin_pi_value
                                                    @endif
                                                    ">{{ $pi->pi_value??'' }}</td>
                                                <td class="vertical-align-center">{{ $pi->delivery_date??'' }}</td>
                                            </tr>
                                        @endforeach
		                            </tbody>
		                            <tfoot class="sum-tfoot" style="text-align: right;">
		                            	<tr class="tr_visible">
			                               <td colspan="11" style="text-align: right;">Total Fabric</td>
			                               <td id="fab_total_booking_qty">0</td>
			                               <td id="fab_total_pi_qty">0</td>
			                               <td id="fab_total_pi_value">0</td>
			                               <td></td>
			                            </tr>
		                            	<tr class="tr_visible" style="text-align: right;">
			                               <td colspan="11" style="text-align: right;">Total Sewing Accessories</td>
			                               <td id="sw_total_booking_qty">0</td>
			                               <td id="sw_total_pi_qty">0</td>
			                               <td id="sw_total_pi_value">0</td>
			                               <td></td>
			                            </tr>
		                            	<tr class="tr_visible" style="text-align: right;">
			                               <td colspan="11" style="text-align: right;">Total Finishing Accessories</td>
			                               <td id="fin_total_booking_qty">0</td>
			                               <td id="fin_total_pi_qty">0</td>
			                               <td id="fin_total_pi_value">0</td>
			                               <td></td>
			                            </tr>

			                            <tr class="tr_visible" style="text-align: right;">
			                               <td colspan="11" style="text-align: right;">Grand Total</td>
			                               <td id="grand_total_booking_qty">0</td>
			                               <td id="grand_total_pi_qty">0</td>
			                               <td id="grand_total_pi_value">0 </td>
			                               <td>
                                               <input type="hidden" id="total-pi-qty" name="total_pi_qty" value="0">
                                               <input type="hidden" id="total-pi-value" name="total-pi-value" value="0">
                                           </td>
			                            </tr>
		                            </tfoot>
		                        </table>
		                    </div>
		                </div>
		            </div>
		        </div>
        </div><!-- /.page-content -->
    </div>
</div>
@push('js')
<script type="text/javascript">
$( document ).ready(function() {
	calculateSubTotal();
});

function calculateSubTotal(){

    var fab_total_booking_qty= 0;
    var sw_total_booking_qty= 0;
    var fin_total_booking_qty= 0;

    var fab_pi_qty= 0;
    var sw_pi_qty= 0;
    var fin_pi_qty= 0;

    var fab_pi_value= 0;
    var sw_pi_value= 0;
    var fin_pi_value= 0;

    // grand total
    var grand_total_booking_qty = 0;
    var grand_total_pi_qty = 0;
    var grand_total_pi_value = 0;
    //fabric booking total quantity
    $(".fab_booking_qty").each(function(i, v) {
        fab_total_booking_qty = parseFloat(parseFloat(fab_total_booking_qty)+parseFloat($(this).text())).toFixed(6);
    });

    //sewing booking total quantity
    $(".sw_booking_qty").each(function(i, v) {
        sw_total_booking_qty = parseFloat(parseFloat(sw_total_booking_qty)+parseFloat($(this).text())).toFixed(6);
    });

    //finishing booking total quantity
    $(".fin_booking_qty").each(function(i, v) {
        fin_total_booking_qty = parseFloat(parseFloat(fin_total_booking_qty)+parseFloat($(this).text())).toFixed(6);
    });

    //fabric PI total quantity
    $(".fab_pi_qty").each(function(i, v) {
        fab_pi_qty = parseFloat(parseFloat(fab_pi_qty)+parseFloat($(this).text())).toFixed(6);
    });

    //sewing PI total quantity
    $(".sw_pi_qty").each(function(i, v) {
        sw_pi_qty = parseFloat(parseFloat(sw_pi_qty)+parseFloat($(this).text())).toFixed(6);
    });

    //finishing PI total quantity
    $(".fin_pi_qty").each(function(i, v) {
        fin_pi_qty = parseFloat(parseFloat(fin_pi_qty)+parseFloat($(this).text())).toFixed(6);
    });

    //fabric PI total value
    $(".fab_pi_value").each(function(i, v) {
        fab_pi_value = parseFloat(parseFloat(fab_pi_value)+parseFloat($(this).text())).toFixed(6);
    });

    //sewing PI total value
    $(".sw_pi_value").each(function(i, v) {
        sw_pi_value = parseFloat(parseFloat(sw_pi_value)+parseFloat($(this).text())).toFixed(6);
    });

    //finishing PI total value
    $(".fin_pi_value").each(function(i, v) {
        fin_pi_value = parseFloat(parseFloat(fin_pi_value)+parseFloat($(this).text())).toFixed(6);
    });

    //grand
    grand_total_booking_qty= parseFloat(parseFloat(fab_total_booking_qty)+parseFloat(sw_total_booking_qty)+parseFloat(fin_total_booking_qty)).toFixed(6);
    grand_total_pi_qty= parseFloat(parseFloat(fab_pi_qty)+parseFloat(sw_pi_qty)+parseFloat(fin_pi_qty)).toFixed(6);
    grand_total_pi_value= parseFloat(parseFloat(fab_pi_value)+parseFloat(sw_pi_value)+parseFloat(fin_pi_value)).toFixed(6);

    $("#grand_total_booking_qty").text(grand_total_booking_qty);
    $("#grand_total_pi_qty").text(grand_total_pi_qty);
    $("#grand_total_pi_value").text(grand_total_pi_value);

    //sub
    $("#fab_total_booking_qty").text(fab_total_booking_qty);
    $("#sw_total_booking_qty").text(sw_total_booking_qty);
    $("#fin_total_booking_qty").text(fin_total_booking_qty);

    $("#fab_total_pi_qty").text(fab_pi_qty);
    $("#sw_total_pi_qty").text(sw_pi_qty);
    $("#fin_total_pi_qty").text(fin_pi_qty);

    $("#fab_total_pi_value").text(fab_pi_value);
    $("#sw_total_pi_value").text(sw_pi_value);
    $("#fin_total_pi_value").text(fin_pi_value);

    $("#total-pi-qty").val(grand_total_pi_qty);
    $("#total-pi-value").val(grand_total_pi_value);
}
</script>
@endpush

@endsection
