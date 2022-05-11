@extends('hr.layout')
@section('title', 'Approval Process')
@push('css')
<style type="text/css">
     <style type="text/css">
        input[type=date]{
            position: relative;
        }
        input[type="date"]::-webkit-inner-spin-button,
        input[type="date"]::-webkit-calendar-picker-indicator {
            position: absolute;
            right:0;
            -webkit-appearance: none;
        }
        .table td {
            padding: 3px 5px;
        }
        table.table-head th{
            top: -1px;
            z-index: 10;
            vertical-align: middle !important;
        }
        .table th {
            padding: .5rem;
            vertical-align: middle !important;
        }
    .btn-primary.disabled, .btn-primary:disabled {
        color: #fff;
        background-color: #595f65;
        border-color: #53595f;
        background: #6c757d;
    }
  .iq-accordion-block{: ;
    padding: 10px 0;
  }
  .eligible-data .disburse-button{
    display: none;

  }
  .notifyjs-wrapper {
    z-index: 10000!important;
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
                    <a href="{{ url('/merch') }}"> Merchandising </a>
                </li>
                <li>
                    <a href="{{ url('merch/style/style_list') }}"> Style </a>
                </li>
                <li class="active">Approval Process</li>

                <li class="top-nav-btn">
                    <div id="unit-summery" class="inline"></div>
                    <button type="button" class="btn btn-sm btn-primary hidden-print print-hidden eligible-print" onclick="printDiv('print-section')" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report" style="display:none"><i class="las la-print"></i> </button>
                    <a class="btn view no-padding clear-filter" data-toggle="tooltip" data-placement="top" title="" data-original-title="Clear Filter">
                        <i class="las la-redo-alt" style="color: #f64b4b; border-color:#be7979"></i>
                    </a>

                    <a class="btn view no-padding filter" data-toggle="tooltip" data-placement="top" title="" data-original-title="Advanced Filter">
                        <i class="fa fa-filter"></i>
                    </a>
                </li>
            </ul><!-- /.breadcrumb -->
        </div>


        <div class="iq-card">
            <div class="iq-card-body">
                <div class="approval-result" id="result-data">
                    <form id="process-action" action="{{url('hr/payroll/benefits-bulk-process-approval')}}" method="post">
                        @csrf

                        <div id="print-section">
                            <div id="incr-print" style="height: calc(60vh - 30px); overflow-y: auto;">
                                <div class="row w-100" style="">
                                    <!-- ### -->
                                    <div class="col-md-12 text-center mb-5">
                                        <h3 style="font-weight: bold;">MBM Group</h3>
                                    </div>
                                </div>
                                <table id="increment-table" class="table table-head table-hover" style="width:100%;border:1px solid #ccc;font-size:9px;position: relative;" cellpadding="2" cellspacing="0" border="1" align="center">
                                    <thead>
                                        <tr>
                                            <th class="text-center">SL</th>
                                            <th>Product Type</th>
                                            <th class="text-center">Style Reference 1</th>
                                            <th>Season</th>
                                            <th>Buyer</th>
                                            <th>Brand</th>
                                            <th>Style Reference 2</th>
                                            <th class="text-center">SMV</th>
                                            <th class="text-center">FOB</th>
                                            <th>Local Agent</th>
                                            <th>&nbsp;</th>
                                            <th class="text-center"><input type="checkbox" class="checkBoxGroup" onclick="checkAllGroupRecurit(this)" id="check-all" /></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $i = 0; $checkerConut = 0; @endphp
                                        @foreach($styles as $style)
                                        <tr id="row-{{ $style->stl_id }}">
                                            <td class="text-center">{{ ++$i }}</td>
                                            <td class="associate-right">

                                                <a class="" data-toggle="tooltip" data-placement="top" title="" data-original-title='Right Click Action'>{{ $style->prd_type_name }}</a>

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
                                            <td>{{ $style->stl_product_name }}</td>
                                            <td class="text-center">{{ $style->stl_smv }}</td>
                                            <td class="text-center">{{ $style->agent_fob }}</td>
                                            <td>{{ $style->agent_name }}</td>
                                            <td class="text-center">
                                                <div class="action-section" style="position: relative">
                                                    <button type="button" class="btn btn-primary btn-sm audit-pass" onClick="changeApproveStatus(1,'{{$style->mca_id}}')" data-status="1"  data-type="approval" data-toggle="tooltip" data-placement="top" title="" data-original-title='' style="font-size: 5px;"><i class="las la-check"></i></button>
                                                    <button type="button" class="btn btn-danger btn-sm audit-fail-btn" onClick="changeApproveStatus(2,'{{$style->mca_id}}')" data-toggle="tooltip" data-placement="top" title="" data-original-title='' style="font-size: 5px;"><i class="las la-times"></i></button>
                                                    <div class="popover bs-popover-left cancleAuditPopover popover-right" role="tooltip" id="popover-{{$style->mca_id}}" x-placement="left" style="display:none;position:absolute;z-index:5;">
                                                        <div class="arrow" style="top: 37px;"></div>
                                                        <h3 class="popover-header"></h3>
                                                        <div class="popover-body">
                                                            <textarea id="cancle_{{ $style->mca_id }}" class="form-control cancle-textarea" placeholder="Write comment..."></textarea>
                                                        </div>
                                                        <div class="popover-footer text-right">
                                                            <button type="button" class="btn btn-danger btn-sm mr-2" style="margin-bottom: 4px; font-size: 12px;" onClick="$('.cancleAuditPopover').hide();">Close</button>
                                                            <button type="button" class="btn btn-success btn-sm audit-fail" data-type="reject" onClick="rejectStyleApprove({{ $style->mca_id }})" style="margin-right: 10px; margin-bottom: 4px; font-size: 12px;">Save</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <input type='checkbox' class="checkbox-inc style_chk" style="margin: 0 auto;" onclick="getSum()" value="{{ $style->mca_id }}" id="check_{{$style->mca_id}}" />
                                            </td>
                                        </tr>
                                        @endforeach
                                        @if($i == 0)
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
                                                    <button type="button" class="btn btn-sm btn-danger reject-btn-process process-submit" data-type="reject" onclick="bulkStatusChange(2)"><i class="fa fa-save"></i> Reject</button>
                                                    <button type="button" class="btn btn-sm btn-success approve-btn-process process-submit" onclick="bulkStatusChange(1)" data-type="approval"><i class="fa fa-save"></i> Approve</button>
                                                @endif
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@include('merch.common.right-modal')
@push('js')
<script src="{{ asset('assets/js/moment.min.js')}}"></script>
<script type="text/javascript">
getSum();
function getSum()
{
    var total = 0;
    $('.style_chk').each(function( index ) {
        if($(this).is(':checked')){
            total++;
        }
    });

    $('#total_style').text(total);
    if(total > 0){
        $(".reject-btn-process").attr('disabled', false);
        $(".approve-btn-process").attr('disabled', false);
    }else{
        $(".reject-btn-process").attr('disabled', true);
        $(".approve-btn-process").attr('disabled', true);
    }
}
function checkAllGroupRecurit(val){
    if($(val).is(':checked')){
        $('.style_chk').prop("checked", true);
    }else{
        $('.style_chk').prop("checked", false);
    }
    getSum();
}

function changeApproveStatus(status,mca_id)
{
    if(status == 1)
    {
        $(".cancleAuditPopover").hide();
        $.ajax({
            url: "{{url('merch/style/change-style-approve-status')}}",
            type: "POST",
            data:{status:status,mca_id:mca_id,_token:"{{ csrf_token() }}"},
            dataType:"JSON",
            success: function(response){
                if(response.status == 'success'){
                    $.notify(response.msg,response.status);
                    location.reload();
                }else{
                  console.log(response);
                }
            }
        });
    }else{
        $(".cancleAuditPopover").hide();
        $("#popover-"+mca_id).show();
    }
}
function rejectStyleApprove(mca_id)
{
    let comment = $(`#cancle_${mca_id}`).val();
    $.ajax({
        url: "{{url('merch/style/change-style-approve-status')}}",
        type: "POST",
        data:{status:2,mca_id:mca_id,comment:comment,_token:"{{ csrf_token() }}"},
        dataType:"JSON",
        success: function(response){
            if(response.status == 'success'){
                $.notify(response.msg,response.status);
                location.reload();
            }else{
                console.log(response);
            }
        }
    });

}

function bulkStatusChange(status)
{
    let ids = [];
    $('.style_chk').each(function() {
        if($(this).is(':checked')){
            ids.push($(this).val());
        }
    });
    if(ids.length > 0){
        let comment = $('#comment').val();
        $.ajax({
            url: "{{url('merch/style/style-bulk-process-approval')}}",
            type: "POST",
            data:{status:status,mca_ids:ids,comment:comment,_token:"{{ csrf_token() }}"},
            dataType:"JSON",
            success: function(response){
                if(response.status == 'success'){
                    $.notify(response.msg,response.status);
                    location.reload();
                }else{
                    console.log(response);
                }
            }
        });
    }
}

$(document).on("click", ".costing_card", function(e) {
    var id = $(this).data('id');
    $("#right-modal-title").html('Style Costing Details');
    $('#right_modal_item').modal('show');
    $("#content-result").html(loaderContent);
    $.ajax({
        url: "{{ url('merch/style/style-costing-details') }}/"+id,
        type: "GET",
        success: function(response){
            $("#content-result").empty().html(response);
        }
    });
});

$(document).on("click", ".associate-right", function(e) {
    $(".auditpopover").hide();
    $(this).parent().find('.auditpopover').toggle(100);
});

$(document).on("contextmenu", ".associate-right", function(e) {
    // Show contextmenu
    $(".context-menu").hide();
    $(this).parent().find('.context-menu').toggle(100).css({
        display:"block",
        left: "70px"
    });

    // disable default context menu
    return false;
});

// Hide context menu
$(document).bind('contextmenu click',function(){
    $(".context-menu").hide();
});

$(document).mouseup(function(e)
{
    var auditpopover = $(".auditpopover");
    var cancleAuditPopover = $(".cancleAuditPopover");
    if (!auditpopover.is(e.target) && auditpopover.has(e.target).length === 0)
    {
        auditpopover.hide();
    }
    if (!cancleAuditPopover.is(e.target) && cancleAuditPopover.has(e.target).length === 0)
    {
        cancleAuditPopover.hide();
    }
});
</script>
@endpush

@endsection
