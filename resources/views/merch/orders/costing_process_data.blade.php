<form id="process-action" method="post">
    @csrf

    <div id="print-section">
        <div id="incr-print" style="height: calc(60vh - 10px); overflow-y: auto;">
            <div class="row w-100" style="">
                <!-- ### -->
                <div class="col-md-12 text-center">
                    <h3 style="font-weight: bold;">Order Costing List</h3>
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
                        <th class="text-center">Brand</th>
                        <th class="text-center">Season</th>
                        <th class="text-center">Style No</th>
                        <th class="text-center">Year Month</th>
                        <th class="text-center">Quantity</th>
                        <th class="text-center">Delivery Date</th>
                        <th class="text-center">FOB</th>
                        <th class="text-center">CPM</th>
                        <th class="text-center">Approval Level</th>
                        <th>Stl Costing</th>
                        <th>&nbsp;</th>
                        <th class="text-center"><input type="checkbox" class="checkBoxGroup" onclick="checkAllGroupRecurit(this)" id="check-all" /></th>
                    </tr>
                </thead>
                <tbody>
                    @php $i = 0; $checkerConut = 0; @endphp
                    @if(!empty($orders) && count($orders) > 0)
                        @foreach($orders as $order)
                        <tr id="row-{{ $order->order_id }}">
                            <td class="text-center">{{ ++$i }}</td>
                            <td class="associate-right text-center">

                                <a class="costing_card" data-id="{{ $order->mca_id }}" data-toggle="tooltip" data-placement="top" title="" >{{ $order->order_code }}</a>

                                <div class="context-menu" id="context-menu-file-{{$order->mca_id}}" style="display:none;position:absolute;z-index:5;">
                                    <ul>
                                        <li>
                                            <a class="textblack costing_card" data-type="costingcard" data-id="{{ $order->mca_id }}"><i class="lar la-id-card"></i> Details</a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                            <td class="text-center">{{ $order->unit }}</td>
                            <td class="text-center">{{ $order->b_name }}</td>
                            <td class="text-center">{{ $order->br_name }}</td>
                            <td class="text-center">{{ $order->se_name }}</td>
                            <td class="text-center">{{ $order->stl_no }}</td>
                            <td class="text-center">{{ $order->order_year.'-'.date('M',strtotime($order->order_month)) }}</td>
                            <td class="text-center">{{ $order->order_qty }}</td>
                            <td class="text-center">{{ $order->order_delivery_date }}</td>
                            <td class="text-center">{{ $order->fob }}</td>
                            <td class="text-center {{ $order->cpm_label }}">
                                <a class="{{ $order->cpm_color }}" data-id="{{ $order->mca_id }}" data-toggle="tooltip" data-placement="top" title="CM: {{ $order->cm }} , SMV: {{ $order->stl_smv }}" >{{ $order->cpm }}</a>
                                
                            </td>
                            <td class="text-center">{{ $order->label_name }}</td>
                            <td class="text-center">
                                <a type="button" class="btn btn-primary btn-xs" target="_blank" href='{{ url("merch/style-costing/$order->stl_id") }}' style="font-size: 5px;" data-toggle="tooltip" data-placement="top" title="" data-original-title='Style Costing view'><i class="las la-eye"></i></a>
                            </td>
                            <td class="text-center p-1">
                                <div class="action-section" style="position: relative">
                                    <input type="hidden" id="assess_process_id_{{$order->mca_id}}" value="{{ $order->process_id }}">
                                    <input type="hidden" id="approval_id_{{$order->mca_id}}" value="{{ $order->approval_id }}">
                                    <input type="hidden" id="process_name_{{$order->mca_id}}" value="{{ $order->process_name }}">
                                    @if($order->cpm > 0)
                                    <button type="button" class="btn btn-primary btn-sm audit-pass mr-1" onClick="changeApproveStatus(1,'{{$order->mca_id}}',1)" data-status="1" data-type="approval" data-toggle="tooltip" data-placement="top" title="" data-original-title='' style="font-size: 5px;"><i class="las la-check"></i></button>
                                    <button type="button" class="btn btn-danger btn-sm audit-fail-btn mr-1" onClick="changeApproveStatus(2,'{{$order->mca_id}}',1)" data-toggle="tooltip" data-placement="top" title="" data-original-title='' style="font-size: 5px;"><i class="las la-times"></i></button>
                                    <button type="button" class="btn btn-primary btn-xs costing_card" data-id="{{ $order->mca_id }}" style="font-size: 5px;" data-toggle="tooltip" data-placement="top" title="" data-original-title='view'><i class="las la-eye"></i></button>
                                    @else
                                    <a class="text-red" data-toggle="tooltip" data-placement="top" title="" data-original-title='SMV/CM 0'>CPM 0</a>
                                    @endif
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
                            <td class="text-center">
                                @if($order->cpm > 0)
                                <input type='checkbox' class="checkbox-inc style_chk" style="margin: 0 auto;" onclick="getSum()" value="{{ $order->mca_id }}" id="check_{{$order->mca_id}}" />
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    @else
                    <tr><td colspan="14" class="text-center">No Data found!</td></tr>
                    @endif
                </tbody>

                <tfoot>
                    <tr class="hide-mobile">
                        <td colspan="14" style="text-align: center;position: sticky;background: #ececec;bottom: -1px; z-index: 4;"><b>Total Selected Style <span id="total_style">0</span></b></td>
                    </tr>
                    <tr class="hide-mobile">
                        <td colspan="4"></td>
                        <td colspan="6">
                            <input type="text" id="comment" name="process_comment" class="form-control" placeholder="Enter comment...">

                        </td>
                        <td colspan="4" class="text-right" style="">
                            @if($i > 0)
                                <button type="button" class="btn btn-sm btn-danger reject-btn-process process-submit mr-3" disabled data-type="reject" onclick="bulkStatusChange(2)"><i class="fa fa-times-circle"></i> Reject</button>
                                <button type="button" class="btn btn-sm btn-success approve-btn-process process-submit" disabled onclick="bulkStatusChange(1)" data-type="approval"><i class="fa fa-check-circle"></i> Approve</button>
                            @endif
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</form>
