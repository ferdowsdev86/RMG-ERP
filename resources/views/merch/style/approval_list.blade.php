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
                    <a class="btn view no-padding clear-filter" href="{{ url('merch/style/style-approval-list') }}" data-toggle="tooltip" data-placement="top" title="" data-original-title="Clear Filter">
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

                </div>
            </div>
        </div>
    </div>
</div>

@include('merch.common.right-modal')
@push('js')
<script src="{{ asset('assets/js/moment.min.js')}}"></script>
<script type="text/javascript">
advFilter();
function advFilter()
{
    $.ajax({
        url: "{{ url('merch/style/style-approval-process-data') }}",
        type: "GET",
        success: function(response){
            $("#result-data").empty().html(response);
        }
    });
}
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

function changeApproveStatus(status,mca_id,type)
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
                    advFilter();
                    if(type == 2)
                    {
                        $('#right_modal_item').modal('hide');

                    }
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
function rejectStyleApprove(type,mca_id)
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
                advFilter();
                if(type == 2)
                {
                    $('#right_modal_item').modal('hide');

                }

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
                    advFilter();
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
