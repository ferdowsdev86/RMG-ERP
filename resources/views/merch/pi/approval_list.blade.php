@extends('merch.layout')
@section('title', 'PI TT Payment Approval Process')
@push('css')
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
.iq-accordion-block{
    padding: 10px 0;
}
.eligible-data .disburse-button{
    display: none;
}
.notifyjs-wrapper {
    z-index: 10000!important;
}

@media (max-width: 767px) {
    .hide-mobile
    {
        display: none;
    }
    .breadcrumbs a{
        margin: 10px;
        padding: 10px;
    }
    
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
                    <a href="{{ url('merch/proforma_invoice') }}"> PI </a>
                </li>
                <li class="active">PI TT Payment Approval Process</li>

                <li class="top-nav-btn">
                    <div id="unit-summery" class="inline"></div>
                    <button 
                        type="button" 
                        class="btn btn-sm btn-primary hidden-print print-hidden eligible-print" 
                        onclick="printDiv('print-section')" 
                        data-toggle="tooltip" 
                        data-placement="top" 
                        title="" 
                        data-original-title="Print Report" 
                        style="display:none">
                        <i class="las la-print"></i> 
                    </button>
                    <a 
                        class="btn view no-padding clear-filter" 
                        href="{{ url('merch/proforma-invoice/tt-payment-approval-list') }}" 
                        data-toggle="tooltip" 
                        data-placement="top" 
                        title="" 
                        data-original-title="Clear Filter">
                        <i class="las la-redo-alt" style="color: #f64b4b; border-color:#be7979"></i>
                    </a>

                    <a 
                        class="btn view no-padding filter" 
                        data-toggle="tooltip" 
                        data-placement="top" 
                        title="" 
                        data-original-title="Advanced Filter" 
                        onclick="$('#right_modal_navbar').modal('show')">
                        <i class="fa fa-filter"></i>
                    </a>
                </li>
            </ul>
        </div>


        <div class="iq-card">
            <div class="iq-card-body">
                <div class="approval-result" id="result-data">

                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal right fade" id="right_modal_navbar" data-keyboard="false" data-backdrop="static" role="dialog" aria-labelledby="right_modal_navbar">
    <div class="modal-dialog modal-lg navbar-modal" role="document" >
        <div class="modal-content">
            <div class="modal-header fixed-head">
                <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                    <i class="las la-chevron-left"></i>
                </a>
                <h5 class="modal-title right-modal-title text-center" id="navbar-title-right"> &nbsp; </h5>
            </div>
            <form id="filterForm">
                <div class="modal-body" style="margin-top: 45px;">
                    @csrf
                    <div class="form-group has-float-label select-search-group" data-select2-id="53">
                        <select name="buyer" id="buyer" class="form-control capitalize select-search select2-hidden-accessible"
                        data-select2-id="buyer" tabindex="-1" aria-hidden="true">
                        <option value="">Select Please </option>
                        @if (!empty($buyer))
                            @foreach ($buyer as $b_id => $b_name)
                            <option value="{{$b_id}}">{{$b_name}}</option>
                            @endforeach
                        @endif
                        </select>
                        <label for="buyer">Buyer</label>
                    </div>
                    <div class="form-group has-float-label select-search-group" data-select2-id="53">
                        <select name="supplier" id="supplier" class="form-control capitalize select-search select2-hidden-accessible"
                        data-select2-id="supplier" tabindex="-1" aria-hidden="true">
                        <option value="">Select Please </option>
                        @if (!empty($supplier))
                            @foreach ($supplier as $sup_id => $sup_name)
                            <option value="{{$sup_id}}">{{$sup_name}}</option>
                            @endforeach
                        @endif
                        </select>
                        <label for="supplier">Supplier</label>
                    </div>

                </div>

                <div class="modal-footer">
                    <div class="form-group">

                      <button class="btn btn-primary nextBtn btn-lg pull-right filterBtnSubmit" onClick="advFilter()" type="button" ><i class="fa fa-filter"></i> Filter</button>
                    </div>
                  </div>
            </form>
        </div>
    </div>
</div>
@include('merch.common.right-modal')
@push('js')
<script src="{{ asset('assets/js/moment.min.js')}}"></script>
<script type="text/javascript">
$('body').addClass('sidebar-main-menu');
advFilter();

function advFilter()
{   
    var data = $("#filterForm").serialize() + '&' + $("#formReport").serialize();
    $.ajax({
        url: "{{ url('merch/proforma-invoice/tt-payment-approval-process-data') }}",
        type: "POST",
        data: data,
        success: function(response){
            // For mobile responsiveneness
            if (window.innerWidth <= 768)
            {
                const parser = new DOMParser();
                const doc = parser.parseFromString(response, 'text/html');
                const tables = doc.querySelectorAll('table');
                const cardContainer = doc.createElement('div');
                cardContainer.className = 'card-container';
                tables.forEach(table => {
                    table.classList.add('table-responsive');
                    const rows = table.querySelectorAll('tr');
                    const headers = rows[0].querySelectorAll('th');
                    const tableBody = table.querySelector('tbody');
                    const headings = Array.from(headers).map(th => th.textContent.trim());
                    rows[0].style.display = 'none';
                    
                    rows.forEach(row => {
                        console.log(row);
                        if (row.style.display !== 'none')
                        {
                            const cells = row.querySelectorAll('td');
                            const card = doc.createElement('div');
                            card.className = 'card mb-3';
                            
                            const cardBody = doc.createElement('div');
                            cardBody.className = 'card-body';

                            // Map each cell to a heading
                            cells.forEach((cell, index) => {
                                const headingText = headings[index];
                                const cellText = cell.innerHTML.trim(); // Use innerHTML for links and badges
                                console.log(cell.classList)
                                if (!cell.classList.contains('hide-mobile'))
                                {
                                    // Create a paragraph or div for each field
                                    const fieldDiv = doc.createElement('div');
                                    fieldDiv.className = 'field';
                                    if (cell.textContent.includes('Total Receivable Amount:'))
                                    {
                                        fieldDiv.innerHTML = `${cellText}`;
                                    }
                                    else
                                    {
                                        fieldDiv.innerHTML = `<strong>${headingText}:</strong> ${cellText}`;
                                    }
                                    cardBody.appendChild(fieldDiv);
                                }
                                
                            });

                            card.appendChild(cardBody);
                            cardContainer.appendChild(card);
                        }
                    })
                });

                $("#result-data").empty().html(cardContainer.innerHTML);
                // $("#result-data").empty().html(doc.body.innerHTML);
            }
            else
            {
                $("#result-data").empty().html(response);
            }
            $('#right_modal_navbar').modal('hide');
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
            url: "{{url('merch/proforma-invoice/change-tt-payment-approve-status')}}",
            type: "POST",
            data:{status:status,mca_id:mca_id,approval_process: @json($layer),
                process_name:$(`#process_name_${mca_id}`).val(),
                _token:"{{ csrf_token() }}"},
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
        url: "{{url('merch/proforma-invoice/change-tt-payment-approve-status')}}",
        type: "POST",
        data:{status:2,mca_id:mca_id,approval_process: @json($layer),process_name:$(`#process_name_${mca_id}`).val(),comment:comment,_token:"{{ csrf_token() }}"},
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
    let data = [];
    $('.style_chk').each(function() {
        if($(this).is(':checked')){
            let mca_id = $(this).val();
            data.push({'id':mca_id, 'process_name':  $(`#process_name_${mca_id}`).val()});
        }
    });

    if(data.length > 0){
        let comment = $('#comment').val();
        $.ajax({
            url: "{{url('merch/proforma-invoice/tt-payment-bulk-process-approval')}}",
            type: "POST",
            data:{status:status,data:data,
                approval_process: @json($layer),
                comment:comment,_token:"{{ csrf_token() }}"},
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
    $("#right-modal-title").html('PI Details');
    $('#right_modal_item').modal('show');
    $("#content-result").html(loaderContent);
    $.ajax({
        url:`{{ url('merch/proforma-invoice/pi_approval_report/${id}') }}`,
        type: "GET",
        success: function(response)
        {
          // console.log(response);
          if(response !== 'error'){
            $('#content-result').html(response);
            // $('#approval-btn').html(`
            // <button type="button" class="btn btn-danger btn-sm audit-fail-btn mr-3" onClick="rejectStyleApprove(2,${id})" data-toggle="tooltip" data-placement="top" title="" data-original-title='' ><i class="las la-times"></i> Reject</button>
            // <button type="button" class="btn btn-primary btn-sm audit-pass" onClick="changeApproveStatus(1,${id},2)" data-status="1"  data-type="approval" data-toggle="tooltip" data-placement="top" title="" data-original-title=''><i class="las la-check"></i> Approve</button>
            // `);
            // $('.filter').select2({
            //     dropdownParent: $('#right_modal_item')
            // });
          }else{
            $('#content-result').html('<h4 class="text-center">Something wrong, please close and try again!</h4>');
          }
        },
        error: function (reject) {
          console.log(reject);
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

$(document).ready(function(){
    console.log('ready');
});
</script>

@endpush

@endsection
