<div class="panel">
    <div class="panel-body">
        <table class="table table-striped table-bordered table-head">
            <thead>
            <tr>
                <th>SL</th>
                <th>PO</th>
                <th>Color</th>
                <th>Country</th>
                <th>Port/Plant</th>
                <th>Country Address</th>
                <th>Quantity</th>
                @if($order->mr_buyer_b_id == '68')
                <th>Seller</th>
                <th>Delay Code</th>
                <th>Vendor code</th>
                @elseif($order->mr_buyer_b_id == '49')
                <th>Pre Recycled</th>
                @endif
                <th>Rf Id</th>
                <th>Hanger Status</th>
                <th>Shipment Priority</th>
                <th>Selling Fob</th>
                <th>Ex-factory Date</th>
                <th>Files</th>
                <th style="width: 125px;">
                    <!-- <p class="text-center">Action</p> -->
                    <a href="{{ url('merch/po-all-delete/').'/'.$order->order_id }}" class="btn btn-sm btn-outline-danger" data-toggle="tooltip" data-placement="top" title="Delete All PO"onclick="event.preventDefault();
                   if(confirm('Are you really want to delete All PO?')){
                   document.getElementById('form-all-po-delete')
                   .submit()
                   }"><i class="fa fa-trash" ></i> Delete All</a>
                    <form style="display:none" id="form-all-po-delete" method="post" action="{{ url('merch/po-all-delete') }}">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $order->order_id }}">
                    </form>
                </th>
            </tr>
            </thead>

            <tbody>
                @php $i = 0; @endphp
                @if(count($polist) > 0)
                @foreach($polist as $po)
                    <tr>
                        <td>{{ ++$i }}</td>
                        <td>
                            @if($po->ref_po_no != null)
                            <a data-toggle="tooltip" data-placement="top" title="Reference PO: {{$po->ref_po_no}}" class="text-yellow">{{ $po->po_no }}</a>
                            @else
                            {{ $po->po_no }}
                            @endif
                        </td>
                        <td>
                            @if(in_array($order->mr_buyer_b_id, [49, 47]) && (isset($po->files) && count($po->files) > 0))
                            {{ $po->remarks != null?$po->remarks:($getColor[$po->clr_id]??'') }}
                            @else
                            {{ $getColor[$po->clr_id]??'' }}
                            @endif
                        </td>
                        <td>
                            {{ $getCountry[$po->country_id]??'' }}
                        </td>
                        <td>
                            {{ $po->others != null?$po->others:($getPort[$po->port_id]->port_name??'') }}
                        </td>
                        <td>{{ $po->country_address }}</td>
                        <td>
                            <a class="po-qty-raw" data-po-id="{{ $po->id }}" data-po-qty="{{ $po->po_qty }}" data-po-no="{{ $po->po_no }}" data-toggle="tooltip" data-placement="top" title="Size Breakdown Qty">{{ $po->po_qty }}</a>
                        </td>
                        @if($order->mr_buyer_b_id == '68')
                        <td class="@if($po->seller == null)table-danger @else @endif">
                            {{ $po->seller }}
                        </td>
                        <td style="@if($po->priority_flag == '1') background-color:#bce6cc @endif"> 
                            @php
                                $delayCode = $po->priority_flag == '1'?'D8':'Blank';
                            @endphp
                            @if($po->sent_commercial != 1)
                                <a class="po-priority-raw" data-po-id="{{ $po->id }}" data-po-qty="{{ $po->po_qty }}" data-po-no="{{ $po->po_no }}" data-po-delaycode="{{ $po->priority_flag }}" data-toggle="tooltip" data-placement="top" title="Delay Code - {{ $delayCode }}">{{ $delayCode }}</a>
                            @else
                                <a data-toggle="tooltip" data-placement="top" title="Update Lock - Because shipment schedule already sent">{{ $delayCode }}</a>
                            @endif
                            
                        </td>
                        <td>{{ $po->vendor_code }}</td>
                        @elseif($order->mr_buyer_b_id == '49')
                        <td style="@if($po->re_cycle_flag == 1) background-color:#bce6cc @endif"> 
                            @php
                                $reCycle = $po->re_cycle_flag == 1?'Pre Recycled':'No';
                            @endphp
                            <a class="" data-po-id="{{ $po->id }}" data-po-qty="{{ $po->po_qty }}" data-po-no="{{ $po->po_no }}" data-po-recycle="{{ $po->re_cycle_flag }}" data-toggle="tooltip"  data-placement="top" title="Pre Recycled - {{ $reCycle }}">{{ $reCycle }}</a>
                            
                        </td>
                        @endif
                        {{-- // RFID --}}
                        <td style="@if($po->rfid_requirement == 1) background-color:#bce6cc @endif">
                            @php
                                if($po->rfid_requirement == '1'){
                                    $rfidCode = 'Yes';
                                }else if($po->rfid_requirement == '0'){
                                    $rfidCode = 'No';
                                }else{
                                    $rfidCode = $po->rfid_requirement;
                                }
                            @endphp
                            @if($po->sent_commercial != 1)
                                <a class="po-rfid" data-po-id="{{ $po->id }}" data-po-qty="{{ $po->po_qty }}" data-po-no="{{ $po->po_no }}" data-rfid-requirement="{{ $rfidCode }}" data-toggle="tooltip" data-placement="top" title="RFID Requirement - {{ $rfidCode }}">{{ $rfidCode }}</a>
                            @else
                                <a data-toggle="tooltip" data-placement="top" title="Update Lock - Because shipment schedule already sent">{{ $rfidCode }}</a>
                            @endif
                        </td>
                        {{-- // Hanger Status --}}
                        <td style="@if($po->hanger_status == 'Yes') background-color:#bce6cc @endif">
                            @php
                                $delayCode = $po->hanger_status == 1?'Yes':'No';
                            @endphp
                            @if($po->sent_commercial != 1)
                                <a class="po-hanger-status" data-po-id="{{ $po->id }}" data-po-qty="{{ $po->po_qty }}" data-po-no="{{ $po->po_no }}" data-hanger-status="{{ $delayCode }}" data-toggle="tooltip" data-placement="top" title="Hanger Status - {{ $delayCode }}">{{ $delayCode }}</a>
                            @else
                                <a data-toggle="tooltip" data-placement="top" title="Update Lock - Because shipment schedule already sent">{{ $delayCode }}</a>
                            @endif
                        </td>
                        <td> {{ $po->ship_priority_flag == 0?'Regular':'Hot' }} </td>
                        <td> {{ $po->selling_fob }} </td>
                        <td nowrap="">{{ $po->po_ex_fty }}</td>
                        <td>
                            @if(isset($po->files))
                            @foreach($po->files as $file)
                                @php
                                    $fileExteEx = explode('.', $file->file);
                                    $fileEx = end($fileExteEx);
                                    if(in_array($fileEx, ['xlsx', 'xls', 'XLSX', 'XLS'])){
                                        $fileIcon = 'fa-file-excel-o';
                                    }else{
                                        $fileIcon = 'fa-file-pdf-o';
                                    }
                                @endphp
                                <a href='{{ url($file->file) }}' target="_blank"data-toggle="tooltip" data-placement="top" title="" data-original-title="{{ $file->name }} File"  class="btn btn-outline-primary btn-sm capitalize"><i class="fa {{ $fileIcon }}"></i></a> &nbsp; 

                            @endforeach
                            @endif
                        </td>

                        <td>

                            @if(auth()->user()->canany(['Manage Po']))
                                @if($po->sent_commercial == 1)
                                    <a data-toggle="tooltip" data-placement="top" title="PO sent to commercial" data-original-title="PO sent to commercial"><i class="las la-check-circle text-green f-25"></i></a>
                                @else
                                    <a class="btn btn-sm btn-success text-white po-quick-updated" data-po-id="{{ $po->id }}" data-po-qty="{{ $po->po_qty }}" data-po-no="{{ $po->po_no }}" data-hanger-status="{{ $delayCode }}" data-rfid-requirement="{{ $rfidCode }}" data-po-delaycode="{{ $po->priority_flag }}" data-po-ship-flag="{{ $po->ship_priority_flag }}" data-seller="{{ $po->seller }}" data-season-code="{{ $po->season_code }}" data-ship-mode="{{ $po->ship_mode }}" data-inco-term="{{ $po->inco_term }}" data-vendor-code="{{ $po->vendor_code }}" data-selling-fob="{{ $po->selling_fob }}" data-buyer-contract="{{ $po->buyer_contract }}" data-toggle="tooltip" data-placement="top" title="Quick Basic Modify"><i class="las la-fighter-jet"></i></a>
                                    @if($po->cutting_status != 1)
                                    <a href="{{url('merch/po-modify/').'/'.$po->id}}" class="btn btn-sm btn-primary text-white" data-toggle="tooltip" data-placement="top" title="PO Modify"><i class="fa fa-refresh"></i></a>
                                    @endif
                                    @if(isset($po->po_plan) && $po->po_plan > 0 || $po->lock_status == 1 || $po->ref_po_no != '')
                                        @php
                                            if(isset($po->po_plan) && $po->po_plan > 0){
                                                $messagePo = $po->error_message;
                                            }elseif($po->ref_po_no != ''){
                                                $messagePo = 'PO Split From '.$po->ref_po_no;
                                            }else{
                                                $messagePo = 'PO Booking Completed';
                                            }
                                        @endphp
                                        <a class="btn btn-sm btn-outline-default pl-0 pr-0" data-toggle="tooltip" data-placement="top" title="{{ $messagePo }}" data-original-title="{{ $messagePo }}"><i class="las la-check-circle text-green f-25"></i></a>
                                    @else
                                        @if(auth()->user()->canany(['PO Delete']))
                                        <a class="btn btn-sm btn-danger" data-toggle="tooltip" data-placement="top" title="Delete PO"onclick="event.preventDefault();
                                           if(confirm('Are you really want to delete?')){
                                           document.getElementById('form-delete-{{$po->id}}')
                                           .submit()
                                           }"><i class="fa fa-trash" ></i></a>
                                        <form style="display:none" id="{{'form-delete-'.$po->id}}" method="post" action="{{route('po.destroy',$po->id)}}">
                                            @csrf
                                            @method('delete')
                                        </form>
                                        @endif
                                    
                                    @endif
                                @endif
                            @endif
                            <!-- @if(auth()->user()->canany(['Manage Po']))
                                @if($po->sent_commercial != 1)
                                    <a href="{{url('merch/po/').'/'.$po->id.'/edit'}}" class="btn btn-sm btn-success text-white" data-toggle="tooltip" data-placement="top" title="Edit PO"><i class="fa fa-pencil"></i></a>
                                @endif
                                @if(isset($po->po_plan) && $po->po_plan > 1)
                                <a data-toggle="tooltip" data-placement="top" title="{{ $po->error_message }}" data-original-title="{{ $po->error_message }}"><i class="las la-check-circle text-green f-25"></i></a>
                                <a href="{{ url('merch/po-split/').'/'.$po->id }}" class="btn btn-sm btn-primary text-white" data-toggle="tooltip" data-placement="top" title="PO Split"><i class="fa fa-refresh"></i></a>
                                @elseif($po->sent_commercial != 1 && $po->lock_status != 1)
                                    @if(auth()->user()->canany(['PO Delete']))
                                    <a class="btn btn-sm btn-danger" data-toggle="tooltip" data-placement="top" title="Delete PO"onclick="event.preventDefault();
                                       if(confirm('Are you really want to delete?')){
                                       document.getElementById('form-delete-{{$po->id}}')
                                       .submit()
                                       }"><i class="fa fa-trash" ></i></a>
                                    <form style="display:none" id="{{'form-delete-'.$po->id}}" method="post" action="{{route('po.destroy',$po->id)}}">
                                        @csrf
                                        @method('delete')
                                    </form>
                                    @endif
                                @elseif($po->lock_status == 1)
                                <a data-toggle="tooltip" data-placement="top" title="PO Booking Completed" data-original-title="PO Booking Completed"><i class="las la-check-circle text-green f-25"></i></a>
                                @else
                                <a data-toggle="tooltip" data-placement="top" title="PO sent to commercial" data-original-title="PO sent to commercial"><i class="las la-check-circle text-green f-25"></i></a>
                                @endif
                            @endif -->
                        </td>
                    </tr>
                @endforeach
                @else
                <tr>
                    <td colspan="11" class="text-center">No Data Found!</td>
                </tr>
                @endif
            </tbody>
        </table>

    </div>
</div>

{{-- modal --}}
<div class="modal fade apps-modal" id="po-qty-details" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="height:300px;width: 400px;left: 25%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;margin-bottom: 50px;">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
            <div class="content-area pt-4 pl-4 pb-0">
                <h4 class="font-weight-bold text-center">PO Size color breakdown <b id="po-total-qty"></b></h4>
                <h5 class="text-center">PO No: <b id="size-po-no"></b></h5>
                <h5 class="text-center">Total Qty: <b id="size-po-total-qty"></b></h5>
            </div>
            <div id="po-qty-size-details" class="pb-1" style="overflow:auto"></div>
        </div>
    </div>
</div>

{{-- modal Priority --}}
<div class="modal fade apps-modal" id="po-priority-details" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="height:220px;width: 400px;left: 25%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;margin-bottom: 50px;">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
            <div class="content-area pt-4 pl-4 pb-0">
                <h4 class="font-weight-bold text-center">PO Delay Code <b id="po-total-qty"></b></h4>
                <h5 class="text-center">PO No: <b id="priority-po-no"></b></h5>
                <h5 class="text-center">Total Qty: <b id="priority-po-total-qty"></b></h5>
            </div>
            <div id="po-priority" class="pb-1" style="overflow:auto">
                <div class="panel">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col">
                                <form role="form" method="get" action="{{ url('merch/po-priority-update')}}">
                                    <div class="form-group has-float-label has-required select-search-group">
                                        <select name="priority_flag" id="po-priority-flag">
                                            <option value="1">D8</option>
                                            <option value="0">Blank</option>
                                        </select>
                                        <label  for="po-priority-flag"> Delay code </label>
                                    </div>
                                    <input type="hidden" name="po_id" value="" id="po-priority-id">
                                    <button type="submit" class="btn btn-primary btn-sm "><i class="fa fa-save"></i> Update</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>  
            </div>
        </div>
    </div>
</div>

{{-- modal Rf Id --}}
<div class="modal fade apps-modal" id="po-rfid-modal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="height:220px;width: 400px;left: 25%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;margin-bottom: 50px;">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
            <div class="content-area pt-4 pl-4 pb-0">
                <h4 class="font-weight-bold text-center">RFID Requirement <b id="po-total-qty"></b></h4>
                <h5 class="text-center">PO No: <b id="rfid-po-no"></b></h5>
                <h5 class="text-center">Total Qty: <b id="rfid-po-total-qty"></b></h5>
            </div>
            <div id="po-priority" class="pb-1" style="overflow:auto">
                <div class="panel">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col">
                                <form role="form" method="get" action="{{ url('merch/po-rfid-update')}}">
                                    <div class="form-group has-float-label has-required select-search-group">
                                        <select name="rfid_requirement" id="rfid-requirement">
                                            <option value="1">Yes</option>
                                            <option value="0">No</option>
                                        </select>
                                        <label for="rfid-requirement"> RF Id </label>
                                    </div>
                                    <input type="hidden" name="po_id" value="" id="rfid-po-id">
                                    <button type="submit" class="btn btn-primary btn-sm "><i class="fa fa-save"></i> Update</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>  
            </div>
        </div>
    </div>
</div>

{{-- modal Hanger Status --}}
<div class="modal fade apps-modal" id="po-hanger-status-modal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="height:220px;width: 400px;left: 25%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;margin-bottom: 50px;">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
            <div class="content-area pt-4 pl-4 pb-0">
                <h4 class="font-weight-bold text-center">Hanger Status <b id="po-total-qty"></b></h4>
                <h5 class="text-center">PO No: <b id="hanger-status-po-no"></b></h5>
                <h5 class="text-center">Total Qty: <b id="hanger-status-po-total-qty"></b></h5>
            </div>
            <div id="po-priority" class="pb-1" style="overflow:auto">
                <div class="panel">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col">
                                <form role="form" method="get" action="{{ url('merch/po-hanger-status-update')}}">
                                    <div class="form-group has-float-label has-required select-search-group">
                                        <select name="hanger_status" id="hanger-status">
                                            <option value="1">Yes</option>
                                            <option value="0">No</option>
                                        </select>
                                        <label for="hanger-status"> Hanger Status </label>
                                    </div>
                                    <input type="hidden" name="po_id" value="" id="hanger-status-po-id">
                                    <button type="submit" class="btn btn-primary btn-sm "><i class="fa fa-save"></i> Update</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>  
            </div>
        </div>
    </div>
</div>

{{-- modal quick  --}}
<div class="modal fade apps-modal" id="po-quick-details" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="height:470px;width: 400px;left: 25%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;margin-bottom: 50px;">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
            <div class="content-area pt-4 pl-4 pb-0">
                <h4 class="font-weight-bold text-center">PO Quick Modify <b id="po-total-qty"></b></h4>
                <h5 class="text-center">PO No: <b id="quick-po-no"></b></h5>
                <h5 class="text-center">Total Qty: <b id="quick-po-total-qty"></b></h5>
            </div>
            <div id="po-quick" class="pb-1" style="overflow:auto">
                <div class="panel">
                    <div class="panel-body">
                        <form role="form" method="get" action="{{ url('merch/po-quick-status-update')}}" enctype="multipart/form-data">
                            {{ csrf_field() }} 
                            <input type="hidden" name="po_id" value="" id="po-updated-id">
                            <div class="row">
                                <div class="col">
                                    <div class="form-group has-float-label has-required select-search-group">
                                        <select name="priority_flag" id="quick-priority-flag">
                                            <option value="1">D8</option>
                                            <option value="0">Blank</option>
                                        </select>
                                        <label  for="quick-priority-flag"> Delay code </label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label has-required select-search-group">
                                        <select name="hanger_status" id="quick-hanger-status">
                                            <option value="1">Yes</option>
                                            <option value="0">No</option>
                                        </select>
                                        <label for="quick-hanger-status"> Hanger Status </label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="form-group has-float-label has-required select-search-group">
                                        <select name="rfid_requirement" id="quick-rfid-requirement">
                                            <option value="1">Yes</option>
                                            <option value="0">No</option>
                                        </select>
                                        <label for="quick-rfid-requirement"> RF Id </label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label has-required select-search-group">
                                        <select name="ship_priority_flag" id="quick-shipment-status">
                                            <option value="1">Hot</option>
                                            <option value="0">Regular</option>
                                        </select>
                                        <label for="quick-shipment-status"> Shipment Priority </label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="form-group has-float-label has-required select-search-group">
                                        <input type="text" class="form-control" value="" name="season_code" id="quick-season-code" >
                                        <label for="quick-season-code"> Season Code </label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label has-required select-search-group">
                                        <input type="text" class="form-control" value="" name="ship_mode" id="quick-ship-mode" >
                                        <label for="quick-ship-mode"> Ship Mode </label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="form-group has-float-label has-required select-search-group">
                                        <input type="text" class="form-control" value="" name="inco_term" id="quick-inco-term" >
                                        <label for="quick-inco-term"> Inco Term </label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label has-required select-search-group">
                                        <input type="text" class="form-control" value="" name="vendor_code" id="quick-vendor-code" >
                                        <label for="quick-cendor-code"> Vendor Code </label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="form-group has-float-label has-required select-search-group">
                                        <input type="text" class="form-control" value="" name="selling_fob" id="quick-selling-fob" >
                                        <label for="quick-selling-fob"> Selling Fob </label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label has-required select-search-group">
                                        <input type="text" class="form-control" value="" name="buyer_contract" id="quick-buyer-contract" >
                                        <label for="quick-buyer-contract"> Buyer Contract </label>
                                    </div>
                                </div>
                            </div>
                            
                            @if(in_array($order->mr_buyer_b_id, [68]))
                            <div class="row">
                                <div class="col">
                                    <div class="form-group has-float-label has-required">
                                        <input type="text" class="form-control" value="" name="seller" id="quick-seller" oninput="this.value = this.value.toUpperCase()" required>
                                        <label for="quick-seller"> Seller Name </label>
                                    </div>
                                </div>
                            </div>
                            @endif
                            <!-- <div class="row">
                                <div class="col">
                                    <div class="form-group has-required file-zone">
                                        <label for="file"> PO File Upload </label> 
                                        <input type="file" name="size_color_file" id="file" class="">
                                    </div>
                                </div>
                            </div> -->
                            <hr>
                            <button type="submit" class="btn btn-primary btn-sm "><i class="fa fa-save"></i> Update</button>
                        </form>
                    </div>
                </div>  
            </div>
        </div>
    </div>
</div>



