@extends('merch.layout')
@section('title', 'Order Costing Approval Process')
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
.iq-accordion-block{: ;
    padding: 10px 0;
}
.eligible-data .disburse-button{
    display: none;
}
.notifyjs-wrapper {
    z-index: 10000!important;
}
.custom-font-table thead tr th {
    position: sticky; /* make the table heads sticky */
    top: 0px; /* table head will be placed from the top of the table and sticks to it */
    background: #fff;
    border-bottom: 1px solid #ccc;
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
                    <a href="{{ url('merch/orders') }}"> Order </a>
                </li>
                <li class="active">Costing Approval Process</li>

                <li class="top-nav-btn">
                    <div id="unit-summery" class="inline"></div>
                    <button type="button" class="btn btn-sm btn-primary hidden-print print-hidden eligible-print" onclick="printDiv('print-section')" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report" style="display:none"><i class="las la-print"></i> </button>
                    <a class="btn view no-padding clear-filter" href="{{ url('merch/order/costing-approval-list') }}" data-toggle="tooltip" data-placement="top" title="" data-original-title="Clear Filter">
                        <i class="las la-redo-alt" style="color: #f64b4b; border-color:#be7979"></i>
                    </a>

                    <a class="btn view no-padding filter" data-toggle="tooltip" data-placement="top" title="" data-original-title="Advanced Filter" onclick="$('#right_modal_navbar').modal('show')">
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

// Function to make card like elements from the table
function customMobileTable(response) {
    const parser = new DOMParser();
    const doc = parser.parseFromString(response, 'text/html');

    const text = doc.body.textContent.trim();
    if (text.toLowerCase().includes('no data found')) {
        const noDataNode = document.createElement('div');
        noDataNode.className = 'text-center';
        noDataNode.textContent = 'No data found';
        return noDataNode;
    }

    const tables = doc.querySelectorAll('.results-data-table');
    const tableContainer = doc.createElement('div');
    tableContainer.className = 'table-container';

    tables.forEach(table => {
        table.classList.add('table-responsive');
        const rows = table.querySelectorAll('tr');
        const headers = rows[0].querySelectorAll('th');
        const headings = Array.from(headers).map(th => th.textContent.trim());
        rows[0].style.display = 'none'; // Hide the header row from the original table

        rows.forEach(row => {
            console.log(row);
            if (row.style.display !== 'none' && !row.classList.contains('hide-mobile')) {
                const cells = row.querySelectorAll('td');

                // Create a layout container for each row
                const layoutContainer = doc.createElement('div');
                layoutContainer.className = 'row-container iq-card iq-card-body mb-3';
                layoutContainer.style.boxShadow = '0px 0px 5px rgba(0, 0, 0, 0.4)';


                // Dynamically create card elements based on headings
                for (let index = 0; index < headings.length; index += 2) {
                    if (cells[index]) {
                        // Create a new row div
                        const rowDiv = doc.createElement('div');
                        rowDiv.className = 'row';

                        // Create the left cell div
                        const leftCellDiv = createCellDiv(headings[index], cells[index].innerHTML.trim(), 'left');
                        rowDiv.appendChild(leftCellDiv);

                        // If there is a next heading and cell, create the right cell div
                        if (headings[index + 1] && cells[index + 1]) {
                            const rightCellDiv = createCellDiv(headings[index + 1], cells[index + 1].innerHTML.trim(), 'right');
                            rowDiv.appendChild(rightCellDiv);
                        }

                        layoutContainer.appendChild(rowDiv);
                    }
                }

                // Action Buttons (if present)
                if (cells.length > headings.length) {
                    const actionRow = doc.createElement('div');
                    actionRow.className = 'text-center d-flex p-0 m-0';
                    const actionButtons = cells[headings.length]?.innerHTML.trim();
                    if (actionButtons) {
                        const actionDiv = createFullWidthDiv(actionButtons);
                        actionRow.appendChild(actionDiv);

                        // Style buttons
                        const buttons = actionRow.querySelectorAll('.custom-btn-mobile');
                        buttons.forEach(button => {
                            button.classList.replace('btn-sm', 'btn-lg');
                            button.classList.add('m-2');
                            button.style.justifySelf = 'stretch';
                            button.style.padding = '10px';
                            button.style.width = `calc(90% / ${buttons.length})`;
                        });
                    }
                    layoutContainer.appendChild(actionRow);
                }

                tableContainer.appendChild(layoutContainer);
            }
        });
    });

    return tableContainer;

    function createCellDiv(label, value, align) {
        const div = doc.createElement('div');
        div.className = `col text-${align}`;
        div.innerHTML = `<strong>${label}:</strong> ${value || ''}`;
        return div;
    }

    function createFullWidthDiv(content) {
        const div = doc.createElement('div');
        div.className = 'col-12';
        div.innerHTML = content || '';
        return div;
    }
}

advFilter();
function advFilter()
{
    var data = $("#filterForm").serialize() + '&' + $("#formReport").serialize();
    $.ajax({
        url: "{{ url('merch/order/costing-approval-process-data') }}",
        type: "POST",
        data: data,
        success: function(response){
            // For mobile responsiveneness
            if (window.innerWidth <= 768)
            {

                const iqCardBody = document.querySelectorAll(".iq-card-body")
                iqCardBody.forEach(item => {
                  item.classList.remove('iq-card-body');
                })
                
                const iqCard = document.querySelectorAll(".iq-card")
                iqCard.forEach(item => {
                  item.classList.remove('iq-card');
                })

                const cardContainer = customMobileTable(response);
                $("#result-data").empty().html(cardContainer.innerHTML);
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
            url: "{{url('merch/order/change-costing-approve-status')}}",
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
function rejectStyleApprove(type,mca_id, reason=null)
{
    let comment = $(`#cancle_${mca_id}`).val();
    let reasonFlag = 0;
    let commentFlag = 0;
    if(reason === null || reason === ''){
        reasonFlag = 1;
    }else{
        comment = reason;
    }
    if(comment === null || comment === ''){
        commentFlag = 1;
    }
    if(reasonFlag === 1 && commentFlag === 1){
        $.notify('Please enter reject reason', 'error');
    }else{
        $.ajax({
            url: "{{url('merch/order/change-costing-approve-status')}}",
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
            url: "{{url('merch/order/costing-bulk-process-approval')}}",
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
    $("#right-modal-title").html('Order Details');
    $('#right_modal_item').modal('show');
    $("#content-result").html(loaderContent);
    $.ajax({
        url: "{{ url('merch/order/order-details') }}/"+id,
        type: "GET",
        success: function(response)
        {
          // console.log(response);
          if(response !== 'error'){
            $('#content-result').html(response);
            $('#approval-btn').html(`<textarea id="cancle_stl" class="form-control cancle-textarea" placeholder="Write comment..."></textarea>
            <br>
            <button type="button" class="btn btn-danger btn-sm audit-fail-btn mr-3" onClick="rejectStyleApprove(2,${id} , $('#cancle_stl').val())" data-toggle="tooltip" data-placement="top" title="" data-original-title='' ><i class="las la-times"></i> Reject</button>
            <button type="button" class="btn btn-primary btn-sm audit-pass" onClick="changeApproveStatus(1,${id},2)" data-status="1"  data-type="approval" data-toggle="tooltip" data-placement="top" title="" data-original-title=''><i class="las la-check"></i> Approve</button>
            `);
            $('.filter').select2({
                dropdownParent: $('#right_modal_item')
            });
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
    // Custom functions for mobile
    if (window.innerWidth <= 768)

    {
        console.log('ready-mobile');
        // Add a loading text
        $("#result-data").empty().html("<h4 class='text-center'>Loading...</h4>");

        // Make modal width large and close button larger
        const actionSection = document.querySelectorAll('.right-modal-width');
        actionSection.forEach(item => {
            item.classList.remove('right-modal-width');
            item.style.width = '90%';
            item.querySelector('span').style.fontSize = '30px';
            console.log(item.querySelector('span'));
        });
    }

});

</script>
@endpush

@endsection
