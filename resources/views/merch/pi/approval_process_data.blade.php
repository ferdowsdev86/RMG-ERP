<form id="process-action" method="post">
    @csrf
@php $top_management = auth()->user()->hasRole('Top Management');@endphp
    <div id="print-section">
        <div id="incr-print" style="overflow-x: scroll;">
            <h2 class="text-center font-weight-bold">Raw Materials PI</h2>
            <table id="increment-table" class="table table-head table-hover table-sm" style="width:100%;border:1px solid #ccc;font-size:9px;position: relative;" cellpadding="2" cellspacing="0" border="1" align="center">
                <thead>
                    <tr>
                        <th class="text-center bg-primary text-white">SL</th>
                        <th class="text-center bg-primary text-white">PI No</th>
                        <th class="text-center bg-primary text-white">Unit</th>
                        <th class="text-center bg-primary text-white">Buyer</th>
                        <th class="text-center bg-primary text-white">Supplier</th>
                        <th class="text-center bg-primary text-white">PI Quantity</th>
                        <th class="text-center bg-primary text-white">PI Value</th>
                        <th class="text-center bg-primary text-white">PI Date</th>
                        <th class="text-center bg-primary text-white">PI Type</th>
                        <th class="text-center bg-primary text-white">Payment Receivable</th>
                        @if(auth()->user()->hasRole('Super Admin'))
                        <th class="text-center bg-primary text-white">Approval Level</th>
                        @endif
                        <th class="text-center bg-primary text-white">Action</th>
                        <th class="text-center bg-primary text-white">
                            <div class="form-group" style="display: flex;justify-content: center; align-items: center; vertical-align: middle;">
                                <label class="font-weight-bold text-white" style="margin: 0 5px !important;">Check All</label>
                                <input type="checkbox" class="checkBoxGroup" onclick="checkAllGroupRecurit(this)" id="check-all" />
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @php 
                        $i = 0; $checkerConut = 0; 
                        $raw_mpi_list = collect($pi_list)->whereIn('pi_type', [2, 3, 4]);
                    @endphp
                    @if(!empty($raw_mpi_list) && count($raw_mpi_list) > 0)
                        @foreach($raw_mpi_list as $pi)
                        <tr id="row-{{ $pi->id }}" class="custom-data-row-mobile">
                            <td class="text-center">{{ ++$i }}</td>
                            <td class="associate-right text-center" style="white-space: nowrap;">

                                <a class="costing_card" data-id="{{ $pi->id }}" data-toggle="tooltip" data-placement="top" title="" >{{ $pi->pi_no }}</a>

                                <div class="context-menu" id="context-menu-file-{{$pi->id}}" style="display:none;position:absolute;z-index:5;">
                                    <ul>
                                        <li>
                                            <a class="textblack costing_card" data-type="costingcard" data-id="{{ $pi->id }}"><i class="lar la-id-card"></i> Details</a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                            <td class="text-center" style="white-space: nowrap;">{{ $pi->unit }}</td>
                            <td class="text-center" style="white-space: nowrap;">{{ $pi->b_name }}</td>
                            <td class="text-center" style="white-space: nowrap;">{{ $pi->supplier }}</td>
                            <td class="text-center" style="white-space: nowrap;">{{ $pi->total_pi_qty }}</td>
                            <td class="text-right" style="white-space: nowrap;">${{ $top_management ? number_format($pi->total_pi_value + ($pi->freight_charge ? $pi->freight_charge : 0), 0) : number_format($pi->total_pi_value + ($pi->freight_charge ? $pi->freight_charge : 0), 2) }}</td>
                            <td class="text-center" style="white-space: nowrap;">{{ $pi->pi_date }}</td>
                            <td class="text-center" style="white-space: nowrap;">{{ $pi->tt_foc_type == '3'?'RTGS':'TT' }}</td>
                            <td class="text-center " style="white-space: nowrap;"><h4>{!! $pi->tt_payment_type == 1 ? '<span class="badge badge-success">Yes</span>' : '<span class="badge badge-secondary">No</span>' !!}</h4></td>
                            @if(auth()->user()->hasRole('Super Admin'))
                            <td class="text-center ">{{ $pi->label_name }}</td>
                            @endif
                            <td class="text-center" style="white-space: nowrap;">
                                <div class="action-section" style="position: relative">
                                    <input type="hidden" id="assess_process_id_{{$pi->mca_id}}" value="{{ $pi->process_id }}">
                                    <input type="hidden" id="approval_id_{{$pi->mca_id}}" value="{{ $pi->approval_id }}">
                                    <input type="hidden" id="process_name_{{$pi->mca_id}}" value="{{ $pi->process_name }}">
                                    <button type="button" class="custom-mobile-btn btn btn-primary btn-sm audit-pass mr-3" onClick="changeApproveStatus(1,'{{$pi->mca_id}}',1)" data-status="1"  data-type="approval" data-toggle="tooltip" data-placement="top" title="" data-original-title='' style="font-size: 5px;"><i class="las la-check"></i></button>
                                    <button type="button" class="custom-mobile-btn btn btn-danger btn-sm audit-fail-btn mr-3" onClick="changeApproveStatus(2,'{{$pi->mca_id}}',1)" data-toggle="tooltip" data-placement="top" title="" data-original-title='' style="font-size: 5px;"><i class="las la-times"></i></button>
                                    <button type="button" class="custom-mobile-btn btn btn-warning btn-xs costing_card"  data-id="{{ $pi->id }}" style="font-size: 5px;" data-toggle="tooltip" data-placement="top" title="" data-original-title='view'><i class="las la-eye"></i></button>
                                    <div class="popover bs-popover-left cancleAuditPopover popover-right" role="tooltip" id="popover-{{$pi->mca_id}}" x-placement="left" style="display:none;position:absolute;z-index:5;">

                                        <div class="arrow" style="top: 37px;"></div>
                                        <h3 class="popover-header"></h3>
                                        <div class="popover-body">
                                            <textarea id="cancle_{{ $pi->mca_id }}" class="form-control cancle-textarea" placeholder="Write comment..."></textarea>
                                        </div>
                                        <div class="popover-footer text-right">
                                            <button type="button" class="btn btn-danger btn-sm mr-2" style="margin-bottom: 4px; font-size: 12px;" onClick="$('.cancleAuditPopover').hide();">Close</button>
                                            <button type="button" class="btn btn-success btn-sm audit-fail" data-type="reject" onClick="rejectStyleApprove(1,{{ $pi->mca_id }})" style="margin-right: 10px; margin-bottom: 4px; font-size: 12px;">Save</button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center hide-mobile" style="white-space: nowrap;">
                                <input type='checkbox' class="checkbox-inc style_chk" style="margin: 0 auto;" onclick="getSum()" value="{{ $pi->mca_id }}" id="check_{{$pi->mca_id}}" />
                            </td>
                        </tr>
                        @endforeach
                    @else
                    <tr><td colspan="16" class="text-center">No Data found!</td></tr>
                    @endif
                </tbody>

                <tfoot>
                    <tr class="hide-mobile">
                        <td colspan="{{ auth()->user()->hasRole('Super Admin') ? 13 : 12 }}" style="text-align: center;position: sticky;bottom: -1px; z-index: 4;" class="bg-primary text-white"><b>Total Receivable Amount: <span id="total_pi_value">${{$total_pi_value}}</span></b></td>
                        {{-- <td class="hide-mobile" colspan="2" style="text-align: center;position: sticky;bottom: -1px; z-index: 4;" class="bg-primary text-white"><b>Total Selected PI <span id="total_style">0</span></b></td>
                        <td class="hide-mobile" class="bg-primary text-white"></td> --}}
                    </tr>
                    {{-- <tr class="hide-mobile">
                        <td class="hide-mobile" colspan="{{ auth()->user()->hasRole('Super Admin') ? 4 : 3 }}"></td>
                        <td class="hide-mobile" colspan="5">
                            <input type="text" id="comment" name="process_comment" class="form-control" placeholder="Enter comment...">

                        </td>
                        <td class="hide-mobile" colspan="3" class="text-right"  style="white-space: nowrap;">
                            @if($i > 0)
                                <button type="button" class="btn btn-sm btn-danger reject-btn-process process-submit mr-3" disabled data-type="reject" onclick="bulkStatusChange(2)"><i class="fa fa-times-circle"></i> Reject</button>
                                <button type="button" class="btn btn-sm btn-success approve-btn-process process-submit" disabled onclick="bulkStatusChange(1)" data-type="approval"><i class="fa fa-check-circle"></i> Approve</button>
                            @endif
                        </td>
                    </tr> --}}
                </tfoot>
            </table>

            <h2 class="text-center font-weight-bold">Others PI</h2>
            <table id="increment-table" class="table table-head table-hover table-sm" style="width:100%;border:1px solid #ccc;font-size:9px;position: relative;" cellpadding="2" cellspacing="0" border="1" align="center">
                <thead>
                    <tr>
                        <th class="text-center bg-primary text-white">SL</th>
                        <th class="text-center bg-primary text-white">PI No</th>
                        <th class="text-center bg-primary text-white">Unit</th>
                        <th class="text-center bg-primary text-white">Buyer</th>
                        <th class="text-center bg-primary text-white">Supplier</th>
                        <th class="text-center bg-primary text-white">PI Quantity</th>
                        <th class="text-center bg-primary text-white">PI Value</th>
                        <th class="text-center bg-primary text-white">PI Date</th>
                        <th class="text-center bg-primary text-white">PI Type</th>
                        <th class="text-center bg-primary text-white">Payment Receivable</th>
                        @if(auth()->user()->hasRole('Super Admin'))
                        <th class="text-center bg-primary text-white">Approval Level</th>
                        @endif
                        <th class="text-center bg-primary text-white">Action</th>
                        <th class="text-center bg-primary text-white">
                            <div class="form-group" style="display: flex;justify-content: center; align-items: center; vertical-align: middle;">
                                <label class="font-weight-bold text-white" style="margin: 0 5px !important;">Check All</label>
                                <input type="checkbox" class="checkBoxGroup" onclick="checkAllGroupRecurit(this)" id="check-all" />
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @php 
                        $i = 0; $checkerConut = 0; 
                        $opi_list = collect($pi_list)->whereNotIn('pi_type', [2, 3, 4]);
                    @endphp
                    @if(!empty($opi_list) && count($opi_list) > 0)
                        @foreach($opi_list as $pi2)
                        <tr id="row-{{ $pi2->id }}" class="custom-data-row-mobile">
                            <td class="text-center">{{ ++$i }}</td>
                            <td class="associate-right text-center" style="white-space: nowrap;">

                                <a class="costing_card" data-id="{{ $pi2->id }}" data-toggle="tooltip" data-placement="top" title="" >{{ $pi2->pi_no }}</a>

                                <div class="context-menu" id="context-menu-file-{{$pi2->id}}" style="display:none;position:absolute;z-index:5;">
                                    <ul>
                                        <li>
                                            <a class="textblack costing_card" data-type="costingcard" data-id="{{ $pi2->id }}"><i class="lar la-id-card"></i> Details</a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                            <td class="text-center" style="white-space: nowrap;">{{ $pi2->unit }}</td>
                            <td class="text-center" style="white-space: nowrap;">{{ $pi2->b_name }}</td>
                            <td class="text-center" style="white-space: nowrap;">{{ $pi2->supplier }}</td>
                            <td class="text-center" style="white-space: nowrap;">{{ $pi2->total_pi_qty }}</td>
                            <td class="text-right" style="white-space: nowrap;">${{ $top_management ? number_format($pi2->total_pi_value + ($pi2->freight_charge ? $pi2->freight_charge : 0), 0) : number_format($pi2->total_pi_value + ($pi2->freight_charge ? $pi2->freight_charge : 0), 2) }}</td>
                            <td class="text-center" style="white-space: nowrap;">{{ $pi2->pi_date }}</td>
                            <td class="text-center" style="white-space: nowrap;">{{ $pi2->tt_foc_type == '3'?'RTGS':'TT' }}</td>
                            <td class="text-center " style="white-space: nowrap;"><h4>{!! $pi2->tt_payment_type == 1 ? '<span class="badge badge-success">Yes</span>' : '<span class="badge badge-secondary">No</span>' !!}</h4></td>
                            @if(auth()->user()->hasRole('Super Admin'))
                            <td class="text-center ">{{ $pi2->label_name }}</td>
                            @endif
                            <td class="text-center" style="white-space: nowrap;">
                                <div class="action-section" style="position: relative">
                                    <input type="hidden" id="assess_process_id_{{$pi2->mca_id}}" value="{{ $pi2->process_id }}">
                                    <input type="hidden" id="approval_id_{{$pi2->mca_id}}" value="{{ $pi2->approval_id }}">
                                    <input type="hidden" id="process_name_{{$pi2->mca_id}}" value="{{ $pi2->process_name }}">
                                    <button type="button" class="custom-mobile-btn btn btn-primary btn-sm audit-pass mr-3" onClick="changeApproveStatus(1,'{{$pi2->mca_id}}',1)" data-status="1"  data-type="approval" data-toggle="tooltip" data-placement="top" title="" data-original-title='' style="font-size: 5px;"><i class="las la-check"></i></button>
                                    <button type="button" class="custom-mobile-btn btn btn-danger btn-sm audit-fail-btn mr-3" onClick="changeApproveStatus(2,'{{$pi2->mca_id}}',1)" data-toggle="tooltip" data-placement="top" title="" data-original-title='' style="font-size: 5px;"><i class="las la-times"></i></button>
                                    <button type="button" class="custom-mobile-btn btn btn-warning btn-xs costing_card"  data-id="{{ $pi2->id }}" style="font-size: 5px;" data-toggle="tooltip" data-placement="top" title="" data-original-title='view'><i class="las la-eye"></i></button>
                                    <div class="popover bs-popover-left cancleAuditPopover popover-right" role="tooltip" id="popover-{{$pi2->mca_id}}" x-placement="left" style="display:none;position:absolute;z-index:5;">

                                        <div class="arrow" style="top: 37px;"></div>
                                        <h3 class="popover-header"></h3>
                                        <div class="popover-body">
                                            <textarea id="cancle_{{ $pi2->mca_id }}" class="form-control cancle-textarea" placeholder="Write comment..."></textarea>
                                        </div>
                                        <div class="popover-footer text-right">
                                            <button type="button" class="btn btn-danger btn-sm mr-2" style="margin-bottom: 4px; font-size: 12px;" onClick="$('.cancleAuditPopover').hide();">Close</button>
                                            <button type="button" class="btn btn-success btn-sm audit-fail" data-type="reject" onClick="rejectStyleApprove(1,{{ $pi2->mca_id }})" style="margin-right: 10px; margin-bottom: 4px; font-size: 12px;">Save</button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center hide-mobile" style="white-space: nowrap;">
                                <input type='checkbox' class="checkbox-inc style_chk" style="margin: 0 auto;" onclick="getSum()" value="{{ $pi2->mca_id }}" id="check_{{$pi2->mca_id}}" />
                            </td>
                        </tr>
                        @endforeach
                    @else
                    <tr><td colspan="16" class="text-center">No Data found!</td></tr>
                    @endif
                </tbody>

                <tfoot>
                    <tr class="hide-mobile">
                        <td colspan="{{ auth()->user()->hasRole('Super Admin') ? 10 : 9 }}" style="text-align: center;position: sticky;bottom: -1px; z-index: 4;" class="bg-primary text-white"><b>Total Receivable Amount: <span id="total_pi_value">${{$total_pi_value}}</span></b></td>
                        <td class="hide-mobile" colspan="2" style="text-align: center;position: sticky;bottom: -1px; z-index: 4;" class="bg-primary text-white"><b>Total Selected PI <span id="total_style">0</span></b></td>
                        <td class="hide-mobile" class="bg-primary text-white"></td>
                    </tr>
                    <tr class="hide-mobile">
                        <td class="hide-mobile" colspan="{{ auth()->user()->hasRole('Super Admin') ? 4 : 3 }}"></td>
                        <td class="hide-mobile" colspan="5">
                            <input type="text" id="comment" name="process_comment" class="form-control" placeholder="Enter comment...">

                        </td>
                        <td class="hide-mobile" colspan="3" class="text-right"  style="white-space: nowrap;">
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