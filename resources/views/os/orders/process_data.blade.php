<form id="process-action" method="post">
    @csrf

    <div id="print-section">
        <div id="incr-print" style="height: calc(60vh - 10px); overflow-y: auto;">
            <div class="row w-100" style="">
                <!-- ### -->
                <div class="col-md-12 text-center">
                    <h3 style="font-weight: bold;">GSL Order List</h3>
                </div>
            </div>
            <div id="result-data-cards-mobile">
            <table id="increment-table" class="table table-head table-hover results-data-table" style="width:100%;border:1px solid #ccc;font-size:9px;position: relative;" cellpadding="2" cellspacing="0" border="1" align="center">
                <thead>
                    <tr>
                        <th class="text-center">SL</th>
                        <th class="text-center">Order No</th>
                        <th class="text-center">Unit</th>
                        <th class="text-center">Buyer</th>
                        <th class="text-center">Season</th>
                        <th class="text-center">Style No</th>
                        <th class="text-center">Year Month</th>
                        <th class="text-center">Quantity</th>
                        <th class="text-center">Delivery Date</th>
                        <th class="text-center">FOB</th>
                        <th class="text-center">Order CM</th>
                        <th class="text-center">GSL CM</th>
                        <th class="text-center">Approval Level</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @php $i = 0; $checkerConut = 0; @endphp
                    @if(!empty($orders) && count($orders) > 0)
                        @foreach($orders as $order)
                        <tr id="row-{{ $order->order_id }}">
                            <td class="text-center">{{ ++$i }}</td>
                            <td class="associate-right text-center">

                                <a class="costing_card" data-id="{{ $order->order_id }}" data-toggle="tooltip" data-placement="top" title="" >{{ $order->order_code }}</a>

                                <div class="context-menu" id="context-menu-file-{{$order->order_id}}" style="display:none;position:absolute;z-index:5;">
                                    <ul>
                                        <li>
                                            <a class="textblack costing_card" data-type="costingcard" data-id="{{ $order->order_id }}"><i class="lar la-id-card"></i> Details</a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                            <td class="text-center">{{ $order->unit }}</td>
                            <td class="text-center">GSL</td>
                            <td class="text-center">{{ $order->season }}</td>
                            <td class="text-center">{{ $order->style }}</td>
                            <td class="text-center">{{ $order->month_year }}</td>
                            <td class="text-center">{{ $order->order_qty }}</td>
                            <td class="text-center">{{ $order->odd }}</td>
                            <td class="text-center">{{ $order->order_fob }}</td>
                            <td class="text-center">{{ $order->order_cm }}</td>
                            <td class="text-center">{{ $order->cm }}</td>
                            
                            <td class="text-center">{{ $order->label_name }}
                                
                            </td>
                            
                            <td class="text-center p-1">
                                <div class="action-section" style="position: relative">
                                    <input type="hidden" id="assess_process_id_{{$order->mca_id}}" value="{{ $order->process_id }}">
                                    <input type="hidden" id="approval_id_{{$order->mca_id}}" value="{{ $order->approval_id }}">
                                    <input type="hidden" id="process_name_{{$order->mca_id}}" value="{{ $order->process_name }}">
                                    
                                    <button type="button" class="btn btn-primary btn-md audit-pass mr-1" onClick="changeApproveStatus(1,'{{$order->mca_id}}',1)" data-status="1" data-type="approval" data-toggle="tooltip" data-placement="top" title="" data-original-title='' style="font-size: 5px;"><i class="las la-check"></i></button>
                                    &nbsp; &nbsp;
                                    <button type="button" class="btn btn-danger btn-md audit-fail-btn mr-1" onClick="changeApproveStatus(2,'{{$order->mca_id}}',1)" data-toggle="tooltip" data-placement="top" title="" data-original-title='' style="font-size: 5px;"><i class="las la-times"></i></button>
                                    &nbsp; &nbsp;
                                    <button type="button" class="btn btn-primary btn-md costing_card" data-id="{{ $order->order_id }}" style="font-size: 5px;" data-toggle="tooltip" data-placement="top" title="" data-original-title='view'><i class="las la-eye"></i></button>
                                    
                                    <div class="popover bs-popover-left cancleAuditPopover popover-right" role="tooltip" id="popover-{{$order->mca_id}}" x-placement="left" style="display:none;position:absolute;z-index:5;">
                                        
                                        <div class="arrow" style="top: 37px;"></div>
                                        <h3 class="popover-header"></h3>
                                        <div class="popover-body">
                                            <textarea id="cancle_{{ $order->mca_id }}" class="form-control cancle-textarea" placeholder="Write comment..."></textarea>
                                        </div>
                                        <div class="popover-footer text-right">
                                            <button type="button" class="btn btn-danger btn-sm mr-2" style="margin-bottom: 4px; font-size: 12px;" onClick="$('.cancleAuditPopover').hide();">Close</button>
                                            <button type="button" class="btn btn-success btn-sm audit-fail" data-type="reject" onClick="rejectStyleApprove(1,{{ $order->mca_id }})" style="margin-right: 10px; margin-bottom: 4px; font-size: 12px;">Save</button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    @else
                    <tr><td colspan="14" class="text-center">No Data found!</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</form>
