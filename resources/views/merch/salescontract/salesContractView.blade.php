@extends('merch.layout')
@section('title', 'Sales Contract View')
@section('main-content')
@push('css')
<style type="text/css">



.border-right-none{
    border-right-style: hidden !important;
}

.border-left-none{
    border-right-style: hidden !important;
}

.border-bottom-none{
    border-bottom-style: hidden !important;
}
.margin-right{
    margin-right: 0;
    padding-right: 0;
}

</style>
@endpush

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Merchandising</a>
                </li>

                <li class="active">Sales Contract View</li>
                <li class="top-nav-btn">
                    @if ($last_amend_lock_status == 1)

                    @if($sales->mr_buyer->b_name == 'H&M' && $sales->last_amend_no != 0)
                        <a class="btn btn-sm btn-success mr-3" data-toggle="tooltip" data-placement="top" title="Click To Download Amendment PDF" target="_blank" href="{{ url('merch/sales_contract/report_amend_pdf_download',$sales->id) }}"><i class="las la-file-medical"></i></a>
                        @endif
                        <a class="btn btn-sm btn-danger mr-3" data-toggle="tooltip" data-placement="top" title="Click To Download Contract Report" target="_blank" href="{{ url('merch/sales_contract/report_pdf_download',$sales->id) }}"><i class="las la-file-pdf"></i></a> 
                    @endif
                    
                    <a class="btn btn-sm btn-primary" href="{{ url('merch/sales_contract/sales_contract_list') }}" data-toggle="tooltip" data-placement="bottom" title="Contract List"><i class="las la-list"></i></a>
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
			                <div class="panel-heading page-headline-bar"><h5> Contract Information</h5> </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="panel-body">
                                        <table class="table table-bordered">
                                            <tr class="border-bottom-none">
                                                <th class="border-right-none">Buyer</th>
                                                <td class="border-left-none">: {{ $buyer[$sales->mr_buyer_b_id] }} </td>
                                                <th class="border-right-none margin-right">Export LC / Contract No</th>
                                                <td class="border-right-none">: {{$sales->lc_contract_no}} </td>
                                                <th class="border-right-none">Contract Qty</th>
                                                <td class="border-left-none">: {{$total_qty}}</td>
                                                <th class="border-right-none">Contract Value</th>
                                                <td >: {{$total_value}}</td>
                                            </tr>
                                            <tr class="border-bottom-none">
                                                <th class="border-right-none">Unit</th>
                                                <td class="border-left-none">: {{ $unit[$sales->hr_unit_id]}} </td>
                                                <th class="border-right-none">File</th>
                                                <td class="border-left-none">: {{ $file[$sales->file_no_id]??''}} </td>
                                                <th class="border-right-none margin-right">Buyer Bank</th>
                                                <td class="border-right-none">: {{ $bank[$sales->btb_bank_id]??''}} </td>
                                                <th class="border-right-none">Lien Bank</th>
                                                <td >: {{ $bank[$sales->lc_open_bank_id]??''}}</td>
                                            </tr>
                                            <tr class="">
                                                <th class="border-right-none">Export Type</th>
                                                <td class="border-right-none">: {{ $sales->lc_contract_type }} </td> 
                                                <th class="border-right-none"> Contract Issue Date</th>
                                                <td class="border-right-none">: {{$sales->contract_issue_date ? date('d-m-Y',strtotime($sales->contract_issue_date)):''}}</td>
                                                <th class="border-right-none"> Last Shipment Date</th>
                                                <td class="border-right-none">: {{$sales->lsd ? date('d-m-Y',strtotime($sales->lsd)):''}}</td>
                                                <th class="border-right-none"> Expiry Date</th>
                                                <td>: {{$sales->close_date ? date('d-m-Y',strtotime($sales->close_date)):''}}</td>
                                            </tr>
                                            {{-- <tr class="border-bottom-none">
                                                <th class="border-right-none">Supplier</th>
                                                <td class="border-left-none">: </td>
                                                <th class="border-right-none">Status</th>
                                                <td>: </td>
                                            </tr>
                                            <tr>
                                                <th class="border-right-none">Category</th>
                                                <td class="border-left-none">: </td>
                                                <th class="border-right-none">Ship Mode</th>
                                                <td>: </td>
                                            </tr> --}}
                                        </table>
                                    </div>
                                </div>
                                
                            </div>
                            

	                    </div>
                    </div>
                </div>
                @foreach ($amendData as $key => $order)
                <div class="panel panel-info" id="aaa">
	                <div class="panel-heading page-headline-bar">
                        <table class="table borderless">
                            <?php $amend_qty=0; $amend_order_val=0;?>
                            <tr>
                                <th style="border:none !important;" width="25%">Ammend No:&nbsp;{{$order->amend_no}}</th>
                                <th style="border:none !important;" width="25%">Contract Qty:&nbsp;{{$order->contract_qty}}</th>
                                <th style="border:none !important;" width="25%">Contract Value:&nbsp; {{$order->contract_qty}}</th>
                                <th style="border:none !important;" width="25%">Amend Date:&nbsp;{{$sales->contract_issue_date ? date('d-m-Y',strtotime($order->elc_amend_date)):''}}</th>
                            </tr>
                        </table>
                    </div>
	                <div class="panel-body" style="padding-bottom: 20px; padding-top: 20px;">
		                <!-- 2nd ROW -->
		                <div class="row">
		                    <!-- ORDERS -->
		                    <div class="col-sm-12 table-responsive">
		                        <table class="table table-bordered table-striped" id="boms_table" >
		                            <thead>
                                        <tr>
                                          <th class="text-center" width="20%">Order Number</th>
                                          <th class="text-center" width="20%">Style</th>
                                          <th class="text-center" width="20%">FOB</th>
                                          <th class="text-center" width="20%">Qty</th>
                                          <th class="text-center" width="20%">Value</th>
                                        <tr>
                                    </thead>
		                            {{-- fabric category --}}
		                            <tbody id="order_list_des">
                                        
                                        @foreach($order->details as $key1 => $data)
                                          <tr class="edit_rows" id="{{$data->mr_order_entry_order_id}}">
                                            <td class="text-center" width="20%">{{$data->order_no}}</td>
                                            <td class="text-center" width="20%">{{$data->stl_no}}</td>
                                            <td class="text-center" width="20%">{{$data->contract_fob}}</td>
                                            <td class="text-center" width="20%">{{$data->order_qty}}</td>
                                            <td class="text-center" width="20%">{{$order_value=$data->contract_fob*$data->order_qty}}</td>
                                          </tr>
      
                                          <?php $amend_qty+=$data->order_qty;
                                                $amend_order_val+=$order_value; ?>
                                        @endforeach
                                    </tbody>

                                    <tfoot>
                                        <th width="20%" class="text-right" colspan="3" ><b>Total :</b></th>
                                        <th  class="text-center">{{$amend_qty}}</th>
    
                                        <th class="text-center" width="20%">{{$amend_order_val}}</th>
                                    
                                    </tfoot>
		                            
		                        </table>
		                    </div>
		                </div>
		            </div>
		        </div>
                @endforeach
                
        </div><!-- /.page-content -->
    </div>
</div>
@push('js')
<script>


$( document ).ready(function() {
    $(function () {
        $('[data-toggle="tooltip"]').tooltip()
    });
});
</script>
@endpush

@endsection
