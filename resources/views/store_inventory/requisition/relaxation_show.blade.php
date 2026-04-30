@extends('store_inventory.layout')
@section('title', 'Relaxation')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Store </a>
                </li>
                <li>
                    <a href="#"> Relaxation {{ $relaxation->category }} </a>
                </li> 
                <li class="active"> Slip </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        <div class="page-content">
            <div class="row">
                <div class="col-sm-12">
                    <div class="panel">
                        <div class="panel-body">
                            <div class="row">
                                <div class="col">
                                    <button type="button" class="btn btn-sm btn-primary hidden-print float-right" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report" style="font-size: 14px;" onClick="printReport('printArea')">
                                        <i class="las la-print"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="row" id="printArea">
                                <div class="container-fluid">
                                    <div class="row mb-2">
                                        <div class="col text-center">
                                            <h3>{{ $relaxation->unit_name }}</h3>
                                            <p>{{ $relaxation->unit_address }}</p>
                                        </div>
                                    </div>

                                    <div class="row mb-1" style=" border-radius: 5px;">
                                        @if($relaxation->category == 'issue')
                                        <table class="table table-bordered table-sm w-100">
                                            <tr>
                                                <th width="20%">Buyer Name</th>
                                                <td width="30%">{{ $relaxation->buyer_name }}</td>
                                                <th width="20%">Item</th>
                                                <td width="30%">{{ $relaxation->item_type == 1 ? 'Fabric' : 'Accessories' }}</td>
                                                
                                            </tr>

                                            <tr>
                                                <th width="20%">Requisition No</th>
                                                <td>{{ $relaxation->requisition_no }}</td>

                                                <th>Requisition Date</th>
                                                <td>
                                                    @if($relaxation->category == 'issue')
                                                        {{ $relaxation->requisition_date }}
                                                    @else
                                                        {{ $relaxation->created_at }}
                                                    @endif
                                                </td>
                                            </tr>

                                            <tr>
                                                <th>Issue No</th>
                                                <td>{{ $relaxation->issue_no }}</td>
                                                <th>Issue Date</th>
                                                <td>{{ $relaxation->created_at }}</td>
                                            </tr>
                                            <tr>
                                                <th>Cutting Qty</th>
                                                <td>{{ $relaxation->cutting_qty }}</td>

                                                <th>Gross Consumption</th>
                                                <td>{{ $relaxation->consumption }}</td>
                                            </tr>

                                            <tr>
                                                
                                                <th>Requisition Qty</th>
                                                <td>{{ $relaxation->requisition_qty }}</td>
                                                <th>Issue Qty</th>
                                                <td>{{ $relaxation->issue_qty }}</td>
                                            </tr>

                                            <tr>
                                                <th>Order No</th>
                                                <td>{{ $relaxation->order_code }}</td>
                                                <th>Employee</th>
                                                <td>{{ $relaxation->employee_name }}</td>
                                            
                                            </tr>
                                            <tr>
                                                <th>Floor</th>
                                                <td>{{ $relaxation->hr_floor_name }}</td>
                                                <td colspan="2"></td>
                                            </tr>
                                        </table>
                                        @else
                                        <table class="table table-bordered table-sm w-100">
                                            <tbody>
                                                <tr>
                                                    <td><b>Buyer</b></td>
                                                    <td> {{$relaxation->buyer_name}}</td>
                                                    <td><b>Item</b></td>
                                                    <td> {{ $relaxation->item_type == 1?'Fabric':'Accessories' }}</td>
                                                </tr>
                                                <tr>
                                                    <td><b>Requisition No</b></td>
                                                    <td> {{$relaxation->requisition_no}}</td>
                                                    <td><b>Requisition Date</b></td>
                                                    <td> {{ $relaxation->requisition_date }}</td>
                                                </tr>
                                                <tr>
                                                    <td><b>CPM ID</b></td>
                                                    <td> {{$relaxation->cpm_id}}</td>
                                                    <td><b>Order No.</b></td>
                                                    <td> {{ $relaxation->order_code }}</td>
                                                </tr>
                                                <tr>
                                                    <td><b>Color</b></td>
                                                    @php
                                                        $colors = json_decode($relaxation->color_data,true);
                                                    @endphp
                                                    <td> {{ !empty($relaxation->color_data)
                                                            ? implode(', ', collect($colors)->map(function ($q) {
                                                                return $q['clr_addt_name']
                                                                    ? "{$q['clr_name']} ({$q['clr_addt_name']})"
                                                                    : $q['clr_name'];
                                                            })->toArray())
                                                            : null
                                                        }}</td>
                                                    <td><b>Order Qty</b></td>
                                                    <td> {{ $relaxation->order_qty }}</td>
                                                </tr>
                                                <tr>
                                                    <td><b>Cutting Qty</b></td>
                                                    <td> {{$relaxation->cutting_qty}}</td>
                                                    <td><b>Gross Consumption</b></td>
                                                    <td> {{ $relaxation->consumption }}</td>
                                                </tr>
                                                <tr>
                                                    <td><b>Requisition Qty</b></td>
                                                    <td class="text-success font-weight-bold"> {{$relaxation->requisition_qty}}</td>
                                                    <td colspan="2"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        @endif
                                        
                                    </div>
                                   @if(count($relaxation->rolls) > 0)
                                    <div class="row web-view ">
                                        <div class="col-12" style="padding:0px; margin:0px;">
                                            <!-- <div class="table-responsive" > -->
                                            <table class="table table-bordered table-responsive" style="width:100%;">
                                                <thead class="table-head">
                                                    <tr>
                                                        <th class="text-center" style="width: 5% !important;">
                                                            SL&nbsp;No
                                                        </th>
                                                        <th class="text-center" style="width: 15% !important;">
                                                            Challan No
                                                        </th>
                                                        <th class="text-center" style="width: 15% !important;">
                                                            Package
                                                        </th>
                                                        <th class="text-center" style="width: 15% !important;">
                                                            Color Name
                                                        </th>
                                                        <th class="text-center" style="width: 7% !important;">
                                                           Roll&nbsp;No
                                                        </th>
                                                        <th class="text-center" style="width: 7% !important;">
                                                            Sup Roll
                                                        </th>
                                                        
                                                        <th class="text-center" style="width: 7% !important;">
                                                            Yds
                                                        </th>

                                                        <th class="text-center" style="width: 7% !important;">
                                                            B/Width
                                                        </th>
                                                        <th class="text-center" style="width: 7% !important;">
                                                            Bin No
                                                        </th>
                                                        <th class="text-center" style="width: 7% !important;">
                                                            Warehouse
                                                        </th>
                                                        
                                                        <th class="text-center" style="width: 7% !important;">
                                                            Status
                                                        </th>
                                                        
                                                    </tr>
                                                </thead>

                                                <tbody >
                                                    @php $i =0; @endphp
                                                    @foreach($relaxation->rolls as $roll)
                                                    <tr style="text-align:center;">
                                                        <td> {{ ++$i }}</td>
                                                        <td>{{ $roll->challan_no }}</td>
                                                        <td>{{ $roll->package }}</td>
                                                        <td style="white-space:nowrap;">{{ $roll->clr_name }}</td>
                                                        <td> {{ $roll->roll_no }}</td>
                                                        <td> {{ $roll->sup_roll_no }}</td>
                                                        <td> {{ $roll->qty }}</td>
                                                        <td> {{ $roll->inv_width }}</td>
                                                        <td> {{ $roll->bin_name }}</td>
                                                        <td> {{ $roll->warehouse_name }}</td>
                                                        <td>
                                                            @if($roll->status == 1)
                                                            Request for requisition
                                                            @else
                                                            Already Issued
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="col-12">
                                            <p class="fwb">Remarks: {{ $relaxation->remarks }}</p>
                                        </div>
                                    </div>
                                    @endif
                                     @if($relaxation->category == 'issue')
                                    <div class="row">
                                        <div class="col">
                                            <div class="print-bottom-part">
                                                <div class="row mt-5 d-flex justify-content-between">
                                                    <div class="col text-center">
                                                        <div class="border-bottom"></div>
                                                        <br />

                                                        <b>Receive&nbsp;By</b>
                                                    </div>

                                                    <div class="col text-center">
                                                        <div class="border-bottom"></div>
                                                        <br />
                                                        <b>Cutting In Charge</b>
                                                    </div>

                                                    <div class="col text-center">
                                                        <div class="border-bottom"></div>
                                                        <br />

                                                        <b>Cutting Manager</b>
                                                    </div>
                                                    <div class="col text-center">
                                                        <div class="border-bottom"></div>
                                                        <br />

                                                        <b>Fab Ins Team</b>
                                                    </div>
                                                    <div class="col text-center">
                                                        <div class="border-bottom"></div>
                                                        <br />

                                                        <b>Store in Charge</b>
                                                    </div>
                                                    <div class="col text-center">
                                                        <div class="border-bottom"></div>
                                                        <br />

                                                        <b>Store Manager</b>
                                                    </div>
                                                    <div class="col text-center">
                                                        <div class="border-bottom"></div>
                                                        <br />

                                                        <b>Merchandiser</b>
                                                    </div>
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <!-- panel body  -->
                    </div>
                    <!-- panel  -->
                </div>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script src="{{ asset('assets/js/simple-print.min.js') }}"></script>
    <script type="text/javascript">
    
    function printReport(divArea) {
        var base_url = window.location.origin;
        var print = new SimplePrint({
            styles: [
                base_url + "/assets/css/bootstrap-5-2-0.css",
                base_url + "/assets/css/print/merch/custom-print.css",
            ],
        });

        print.render(document.getElementById(divArea));
    }
    </script>
@endpush
@endsection