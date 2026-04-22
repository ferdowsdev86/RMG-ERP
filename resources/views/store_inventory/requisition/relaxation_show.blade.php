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

                                    <div class="row mb-1" style="background-color: #eeeeee; border-radius: 5px;">
                                        <div class="col-4">
                                            <p><b>Buyer Name :</b>&nbsp;{{ $relaxation->buyer_name }}</p>
                                            <p><b>Item : </b> &nbsp;{{ $relaxation->item_type == 1?'Fabric':'Accessories' }}</p>
                                            <p><b>Challan : </b>&nbsp; 
                                                @php
                                                    $challans = collect($relaxation->challans)->pluck('challan_no')->unique()->toArray();
                                                    $package = collect($relaxation->challans)->pluck('package')->unique()->toArray();
                                                    echo implode(',', $challans);
                                                @endphp
                                            </p>
                                            <p><b>Package : </b>&nbsp; 
                                                @php
                                                    echo implode(',', $package);
                                                @endphp
                                            </p>
                                            @if($relaxation->category == 'requisition')
                                            <p><b>Cutting Qty :</b> &nbsp;{{ $relaxation->cutting_qty }}</p>
                                            <p><b>Gross Consumption:</b> &nbsp;{{ $relaxation->consumption }}</p>
                                            @endif
                                        </div>
                                        <div class="col-5 text-center">
                                            @if($relaxation->category == 'issue')
                                            <p><b>Issue DATE :</b> {{ $relaxation->created_at }}</p>
                                            <p><b>Issue#NO :</b> &nbsp;{{ $relaxation->issue_no }}</p>
                                            <p><b>Issue Qty :</b> &nbsp;{{ $relaxation->issue_qty }}</p>
                                            @endif
                                        </div>
                                        <div class="col-3 text-right">
                                            <p><b>Requisition Date :</b> 
                                                @if($relaxation->category == 'issue')
                                                {{ $relaxation->requisition_date }}
                                                @else
                                                {{ $relaxation->created_at }}
                                                @endif
                                            </p>
                                            <p><b>Requisition No:</b> &nbsp;{{ $relaxation->requisition_no }}</p>
                                            
                                            @if($relaxation->category == 'requisition')
                                            <p><b>Required Qty :</b> &nbsp;{{ $relaxation->required_qty }}</p>
                                            @endif
                                            <p><b>Requisition Qty :</b> &nbsp;{{ $relaxation->requisition_qty }}</p>
                                        </div>
                                    </div>

                                    <div class="row web-view ">
                                        <div class="col-12" style="padding:0px; margin:0px;">
                                            <!-- <div class="table-responsive" > -->
                                            <table class="table table-bordered table-responsive" style="width:100%;">
                                                <thead class="table-head">
                                                    <tr>
                                                        <th class="text-center" style="width: 5% !important;">
                                                            SL&nbsp;No
                                                        </th>
                                                        <th class="text-center" style="width: 7% !important;">
                                                            Order No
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
                                                            Status
                                                        </th>
                                                        
                                                    </tr>
                                                </thead>

                                                <tbody >
                                                    @php $i =0; @endphp
                                                    @foreach($relaxation->rolls as $roll)
                                                    <tr>
                                                        <td> {{ ++$i }}</td>
                                                        @if($relaxation->category == 'requisition' && $relaxation->order_code)
                                                        <td>{{ $relaxation->order_code }}</td>
                                                        @else
                                                        @if ($roll->gi_order_code == $roll->order_code)
                                                            <td> {{ $roll->order_code }} </td>
                                                        @else
                                                            <td title="Gate In order -> Assigned Order"> {{ $roll->gi_order_code }} <i class="las la-arrow-right"></i> {{ $roll->order_code }} </td>
                                                        @endif
                                                        @endif
                                                        
                                                        @if($relaxation->category == 'requisition' && $roll->clr_name)
                                                        <td>{{ $roll->clr_name }}</td>
                                                        @else
                                                            @if ($roll->gi_clr_name == $roll->aw_clr_name)
                                                                <td> {{ $roll->gi_clr_name }} </td>
                                                            @else
                                                                <td title="Gate In Color -> Assigned Color"> {{ $roll->gi_clr_name }} <i class="las la-arrow-right"></i> {{ $roll->aw_clr_name }} </td>
                                                            @endif
                                                        @endif

                                                        <!-- <td> {{ $roll->clr_name }}</td> -->
                                                        <td> {{ $roll->roll_no }}</td>
                                                        <td> {{ $roll->sup_roll_no }}</td>
                                                        <td> {{ $roll->qty }}</td>
                                                        <td> {{ $roll->inv_width }}</td>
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
                                            <h5 class="fwb">Remarks: {{ $relaxation->remarks }}</h5>
                                        </div>
                                    </div>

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