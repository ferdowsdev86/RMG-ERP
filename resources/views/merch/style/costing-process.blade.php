<form id="process-action" method="post">
    @csrf

    <div id="print-section">
        <div id="incr-print" style="height: calc(60vh - 30px); overflow-y: auto;">
            <div class="row w-100" style="">
                <!-- ### -->
                <div class="col-md-12 text-center">
                    <h3 style="font-weight: bold;">Style Costing List</h3>
                </div>
            </div>
            <table id="increment-table" class="table table-head table-hover" style="width:100%;border:1px solid #ccc;font-size:9px;position: relative;" cellpadding="2" cellspacing="0" border="1" align="center">
                <thead>
                    <tr>
                        <th class="text-center">SL</th>
                        <th>Product Type</th>
                        <th class="text-center">Style no</th>
                        <th>Season</th>
                        <th>Buyer</th>
                        <th>Brand</th>
                        <th class="text-center">SMV</th>
                        <th class="text-center">FOB</th>
                        <th class="text-center">CM</th>
                        <th class="text-center">CPM</th>
                        <th class="text-center">Wash CM</th>
                        <th class="text-center">Approval Level</th>
                        <th>&nbsp;</th>
                        <th class="text-center"><input type="checkbox" class="checkBoxGroup" onclick="checkAllGroupRecurit(this)" id="check-all" /></th>
                    </tr>
                </thead>
                <tbody>
                    @php $i = 0; $checkerConut = 0; @endphp
                    @if(!empty($styles) && count($styles) > 0)
                        @foreach($styles as $style)
                        <tr id="row-{{ $style->stl_id }}">
                            <td class="text-center">{{ ++$i }}</td>
                            <td class="associate-right">

                                <a class="costing_card" data-id="{{ $style->mca_id }}" data-toggle="tooltip" data-placement="top" title="" data-original-title='view' >{{ $style->prd_type_name }}</a>

                                <div class="context-menu" id="context-menu-file-{{$style->mca_id}}" style="display:none;position:absolute;z-index:5;">
                                    <ul>
                                        <li>
                                            <a class="textblack costing_card" data-type="costingcard" data-id="{{ $style->mca_id }}"><i class="lar la-id-card"></i> Details</a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                            <td class="text-center">{{ $style->stl_no }}</td>
                            <td>{{ $style->se_name }}</td>
                            <td>{{ $style->b_name }}</td>
                            <td>{{ $style->br_name }}</td>
                            <td class="text-center">{{ $style->stl_smv }}</td>
                            <td class="text-center">{{ $style->agent_fob }}</td>
                            <td class="text-center">{{ $style->cm }}</td>
                            <td class="text-center {{ $style->cpm_label }}">
                                <a class="{{ $style->cpm_color }}" data-id="{{ $style->mca_id }}" data-toggle="tooltip" data-placement="top" title="CM: {{ $style->cm }} , SMV: {{ $style->stl_smv }}" >{{ $style->cpm }}</a>
                                
                            </td>
                            <td class="text-center">{{ $style->wash_cm }}</td>
                            <td class="text-center">{{ $style->label_name }}</td>
                            <td class="text-center">
                                <div class="action-section" style="position: relative">
                                    <input type="hidden" id="assess_process_id_{{$style->mca_id}}" value="{{ $style->process_id }}">
                                    <input type="hidden" id="approval_id_{{$style->mca_id}}" value="{{ $style->approval_id }}">
                                    <input type="hidden" id="process_name_{{$style->mca_id}}" value="{{ $style->process_name }}">
                                    <button type="button" class="btn btn-primary btn-sm audit-pass mr-3" onClick="changeApproveStatus(1,'{{$style->mca_id}}',1)" data-status="1"  data-type="approval" data-toggle="tooltip" data-placement="top" title="" data-original-title='Approve' style="font-size: 5px;"><i class="las la-check"></i></button>
                                    <button type="button" class="btn btn-danger btn-sm audit-fail-btn mr-3" onClick="changeApproveStatus(2,'{{$style->mca_id}}',1)" data-toggle="tooltip" data-placement="top" title="" data-original-title='Reject' style="font-size: 5px;"><i class="las la-times"></i></button>
                                    <button type="button" class="btn btn-primary btn-xs costing_card"  data-id="{{ $style->mca_id }}" style="font-size: 5px;" data-toggle="tooltip" data-placement="top" title="" data-original-title='view'><i class="las la-eye"></i></button>
                                    <div class="popover bs-popover-left cancleAuditPopover popover-right" role="tooltip" id="popover-{{$style->mca_id}}" x-placement="left" style="display:none;position:absolute;z-index:5;">
                                        <div class="arrow" style="top: 37px;"></div>
                                        <h3 class="popover-header"></h3>
                                        <div class="popover-body">
                                            <textarea id="cancle_{{ $style->mca_id }}" class="form-control cancle-textarea" placeholder="Write comment..."></textarea>
                                        </div>
                                        <div class="popover-footer text-right">
                                            <button type="button" class="btn btn-danger btn-sm mr-2" style="margin-bottom: 4px; font-size: 12px;" onClick="$('.cancleAuditPopover').hide();">Close</button>
                                            <button type="button" class="btn btn-success btn-sm audit-fail" data-type="reject" onClick="rejectStyleApprove(1,{{ $style->mca_id }})" style="margin-right: 10px; margin-bottom: 4px; font-size: 12px;">Save</button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <input type='checkbox' class="checkbox-inc style_chk" style="margin: 0 auto;" onclick="getSum()" value="{{ $style->mca_id }}" id="check_{{$style->mca_id}}" />
                            </td>
                        </tr>
                        @endforeach
                    @else
                    <tr><td colspan="12" class="text-center">No Data found!</td></tr>
                    @endif
                </tbody>

                <tfoot>
                    <tr>
                        <td colspan="12" style="text-align: center;position: sticky;background: #ececec;bottom: -1px; z-index: 4;"><b>Total Selected Style <span id="total_style">0</span></b></td>
                    </tr>
                    <tr>
                        <td colspan="4"></td>
                        <td colspan="4">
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
