@extends('accounting.backend.layouts.master-layout')
@section('title', 'Sample Courier')
@section('main-content')
@push('css')
<style>
label.custom-input-label{
    position: absolute;
    top: -10px;
    left: 25px;
    background: #FFF;
    padding: 0 5px;
    color: #004a97;
    font-size: 12px;
    font-family: verdana;
    z-index: 9;
}
input::placeholder {
    -size: 13px;
}
.bg-aliceblue{
    background: aliceblue;
}
.bg-lightblue{
    background: lightblue;
}
.opacity-1{
    opacity: 1;
}
.fs-14{
    font-size: 14px;
}
.fade2 {
    transform: scale(0.9);
    opacity: 0;
    transition: all .2s linear;
}
.fade2.show {
    opacity: 1;
    transform: scale(1);
}
</style>
@endpush
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Merchandising</a>
                </li>
                <li class="active">Courier Document</li>
            </ul><!-- /.breadcrumb -->
        </div>
        {{-- <sample-courier :attributes="{{ json_encode($data) }}" />  --}}

        <div class="card mb-3">
            <div class="card-header radius-top-5 d-flex align-items-center justify-content-between">
                <h3 class="card-title mb-0"><i class="fa fa-list"></i> Courier Document Approval List</h3>
                <div class="card-tools">
                    
                </div>
                <div id="filter-button-div"></div>
            </div>
            <div class="card-body py-4 filter-form-custom-container">
                
                <div id="filter-form-custom" class="form-group row mb-4">
                    <div class="col-lg-2 custom-mobile-filter-item">
                        <select class="form-control" name="spid" id="spid">
                            <option value="">Select</option>
                            @foreach($units as $unit)
                            <option value="{{ $unit['hr_unit_id'] }}" @if($spid == $unit['hr_unit_id']) selected @endif>{{ $unit['hr_unit_name'] }}</option>
                            @endforeach
                        </select>
                        <label class="custom-input-label">Shipper</label>
                    </div>
                    <div class="col-lg-2 custom-mobile-filter-item">
                        <select class="form-control" name="rcid" id="rcid">
                            <option value="">Select</option>
                            @foreach($buyers as $buyer)
                            <option value="{{ $buyer->b_id }}" @if($rcid == $buyer->b_id) selected @endif>{{ $buyer->b_name }}</option>
                            @endforeach
                        </select>
                        <label class="custom-input-label">Buyer</label>
                    </div>
                    <div class="col-lg-2 custom-mobile-filter-item">
                        <select class="form-control" name="ccid" id="ccid">
                            <option value="">Select</option>
                            @foreach($couriers as $courier)
                            <option value="{{ $courier->id }}" @if($ccid == $courier->id) selected @endif)>
                                {{ $courier->courier_code }}
                            </option>
                            @endforeach
                        </select>
                        <label class="custom-input-label">Courier Company</label>
                    </div>
                    <div class="col-lg-2 custom-mobile-filter-item">
                        <input type="text" class="form-control" placeholder="Way Bill Number" name="wbno" value="{{ $wbno }}" id="wbno">
                        <label class="custom-input-label">Way Bill Number</label>
                    </div>
                    <div class="col-lg-2 custom-mobile-filter-item">
                        <button class="btn btn-primary border-0 search-terms custom-form-button-mobile"><i class="fa fa-search"></i></button>
                        @if($reset)
                        <a href="{{ url('accounting/courier-document-approval') }}" class="btn btn-danger border-0 custom-form-button-mobile">
                            <i class="fa fa-times"></i>
                        </a>
                        @endif
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-lg-12">
                        
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0 results-data-table">
                                <thead>
                                    <tr class="text-center">
                                        <th>Sl</th>
                                        <th>Shipper</th>
                                        <th>Buyer</th>
                                        <th>Destination</th>
                                        <th>Order Code</th>
                                        <th>Way Bill Number</th>
                                        <th>Courier</th>
                                        <th>Created At</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                @if(count($qry) > 0)
                                @php
                                $userId = auth()->user()->id;
                                $sl = 1; 
                                @endphp
                                @foreach($qry as $k => $ftc)
                                    <tr>
                                        <td class="text-center">{{ $sl++ }}</td>
                                        <td>{{ $ftc->shipper }}</td>
                                        <td>{{ $ftc->buyer }}</td>
                                        <td>{{ $ftc->country }}</td>
                                        <td>{{ $ftc->order_details }}</td>
                                        <td>{{ $ftc->way_bill_number }}</td>
                                        <td>{{ $ftc->courier }}</td>
                                        <td class="text-center">{{ date('d-m-Y h:i A', strtotime($ftc->created_at)) }}</td>
                                        <td class="text-center">
                                            @if($ftc->status == 1 && $ftc->mca_status == 0)
                                            <a href="javascript:" class="custom-btn-mobile btn btn-info btn-sm sacr-modal-view border-0" rid="{{ $ftc->mca_id }}">
                                                <i class="fa fa-send"></i>
                                            </a>
                                            @endif
                                            <a href="javascript:" rid="{{ $ftc->id }}" class="custom-btn-mobile btn btn-success btn-sm border-0 courier-document-view">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                @else 
                                    <tr class="text-center text-danger">
                                        <th colspan="9">No data found</th>
                                    </tr>
                                @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="result-data-cards-mobile">

        </div>
    </div>
</div>

<div class="modal fade2" id="courier_document_details_view" tabindex="-1" role="dialog" aria-labelledby="courier_document_details_viewLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header py-2 bg-lightblue align-items-center">
            <h3 class="modal-title font-weight-bold" id="courier_document_details_viewLabel">
                <i class="fa fa-eye"></i> Courier Document View
            </h3>
            <i class="fa fa-times-circle text-danger close fa-2x cursor-pointer opacity-1" data-dismiss="modal" aria-label="Close"></i>
      </div>
      <div class="modal-body"></div>
    </div>
  </div>
</div>

<div class="modal right fade" id="exampleModalCenter2024" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="right_modal_navbar">
  <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <form method="post" id="<?=uniqid();?>" action="{{ url('merch/courier-document-bill-submit') }}">
            <div class="modal-header fixed-head">
                <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                    <i class="las la-chevron-left"></i>
                </a>
                <h5 class="modal-title right-modal-title text-center" id="navbar-title-right"> Document Courier Bill Submit </h5>
            </div>
            <div class="modal-body p-4">
                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                <button class="btn btn-primary submit-btn">Submit</button>
            </div>
        </form>
      </div>
  </div>
</div>

<div class="modal fade2" id="sacr-modal-view" tabindex="-1" role="dialog" aria-labelledby="sacr-modal-view-label" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <form method="post" id="<?=uniqid();?>" action="{{ url('merch/sample-courier-approval') }}">
            <input type="hidden" name="id" id="id">
            <div class="modal-header py-2 bg-lightblue align-items-center">
                <h3 class="modal-title font-weight-bold" id="sacr-modal-view-label">
                    <i class="fa fa-check-square"></i> Courier Document Approval
                </h3>
                <i class="fa fa-times-circle text-danger close fa-2x cursor-pointer opacity-1" data-dismiss="modal" aria-label="Close"></i>
            </div>
            <div class="modal-body pb-0">
                <div class="cloned_items"></div>
                <div class="form-group row my-4">
                    <div class="col-lg-12 text-center approval-status">
                        <label class="btn border-1">
                            <input type="radio" name="status" value="3" class="d-none"> Approve
                        </label>
                        <label class="btn border-1">
                            <input type="radio" name="status" value="2" class="d-none"> Reject
                        </label>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-lg-12">
                        <textarea class="form-control" placeholder="Comment" name="comment"></textarea>
                        <label class="custom-input-label">Comment</label>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 justify-content-center">
                <div class="form-error w-100"></div>
                <button class="btn btn-success submit-btn px-5">Confirm</button>
            </div>
        </form>
    </div>
  </div>
</div>
@endsection
@push('js')
<script>
$(document).on("click", ".clone_item_clone", function(){
    var cln = $(this).parents('td').find('.clone_content').clone();
    console.log(cln);
    $("#exampleModalCenter2024").modal('show');
    $("#exampleModalCenter2024 .modal-body").html(cln);
});

$(document).on("change", "#invoice_file", function(e){
    var filename = e.target.files[0].name;
    $(this).next('label').html(filename);
});

$(document).on("click", ".approval-status label", function(){
    $(".approval-status label").removeClass('bg-success');
    $(this).addClass('bg-success');
});
    
$(document).on("click", ".sacr-modal-view", function(){
    var id = $(this).attr('rid');
    var cln = $(this).parents('td').find('.clone_content').clone();
    $("#sacr-modal-view").modal('show');
    $("#sacr-modal-view").find("#id").val(id);
    $("#sacr-modal-view .cloned_items").html(cln);
    // $.ajax({
    //     url: "{{ url('merch/sample-courier-view') }}/"+id,
    //     method: "get",
    //     beforeSend: function(){

    //     },
    //     success: function(rsp){
    //         console.log(rsp);

    //     },
    //     error: function(err){
    //         console.log(err);
    //     }
    // });
});

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$("form").on("submit", function(e){
    e.preventDefault();
    var ts = $(this);
    var myform = document.getElementById(ts.attr("id"));
    var formData = new FormData(myform);
    var btn_txt = ts.find(".submit-btn").text();
    $.ajax({
        url: ts.attr("action"),
        method: "post",
        data: formData,
        cache: false,
        processData: false,
        contentType: false,
        beforeSend: function(){
            //topNotification('warning', 'spin fa-spinner', 'Data Processing...');
            ts.find(".submit-btn").prop("disabled", true).html("<i class='fa fa-spin fa-spinner'></i>");
        },
        success: function (rsp) {
            console.log(rsp);
            if(rsp.error == false){
                $(".form-error").html("<div class='bg-success p-2 align-items-center'><i class='fa fa-check'></i> "+ rsp.msg +"</div>");
                ts.find(".submit-btn").prop("disabled", true).html("<i class='fa fa-check'></i>");
                setTimeout(function(){
                    ts.find(".submit-btn").prop("disabled", false).html(btn_txt);
                    if(rsp.back){
                        window.location = rsp.back;
                    }
                }, 2500);
            } else {
                //topNotification('danger', 'warning', rsp.msg);
                $(".form-error").html("<div class='bg-danger p-2 align-items-center'><i class='fa fa-warning'></i> "+ rsp.msg +"</div>");
                ts.find(".submit-btn").prop("disabled", false).html(btn_txt);
            }
        },
        error: function(err, sts, txt){
            console.log(err);
            var exception = err.responseJSON.exception;
            var page_not_found = err.status;
            var msg = page_not_found == 404 ? 'Not found' : err.responseJSON.message +"<br>File: "+err.responseJSON.file+"<br>Line no: "+err.responseJSON.line;
            var errCont = "";
            var rspTxt = $.parseJSON(err.responseText);
            rspTxt = rspTxt.errors;
            if(rspTxt){
                $.each(rspTxt, function (key, val) {
                    var key = Object.keys(val)[0];
                    errCont += val[key]+"<br>";
                });
            }
            msg = errCont ? errCont : msg;
            //topNotification('danger', 'warning', msg);
            $(".form-error").html("<div class='bg-danger p-2 align-items-center'><i class='fa fa-warning'></i> "+ msg +"</div>");
            ts.find(".submit-btn").prop("disabled", false).html(btn_txt);
        }
    });
});


$(document).on("click", ".courier-document-view", function(){
    var id = $(this).attr('rid');
    $.ajax({
        url: "{{ url('merch/courier-document-view') }}/"+id,
        method: "GET",
        beforeSend: function(){
            $("#courier_document_details_view").modal('show');
            $("#courier_document_details_view .modal-body").html(loaderContent);
        },
        success: function(rsp){
            console.log(rsp);
            var order_details = $.parseJSON(rsp.order_json_data);
            var total_qty = 0;
            var order_codes = 
                "<tr class='text-center bg-aliceblue'>\
                    <th class='py-1' width='150'>Order Code</th>\
                    <th class='py-1'>Style</th>\
                    <th class='py-1' width='100'>Order Qty</th>\
                </tr>";
            $(order_details).each(function(){
                //"[{"order_id":"11722","order_code":"24WISAN071","stl_no":"CSJ50 (WSCE-2358)","order_qty":"20"}]"
                order_codes += 
                '<tr>\
                    <td class="text-center">'+ this.order_code +'</td>\
                    <td>'+ this.stl_no +'</td>\
                    <td class="text-center">'+ this.order_qty +'</td>\
                </tr>';

                total_qty += parseFloat(this.order_qty);
            });

            order_codes += 
            '<tr>\
                <td></td>\
                <td class="text-right font-weight-bold">Total</td>\
                <td class="text-center font-weight-bold">'+ total_qty +'</td>\
            </tr>';

            var cont = 
            '<div class="form-group row">\
                <div class="col-lg-12">\
                    <table class="table table-bordered mb-0">\
                        <tr>\
                            <td class="font-weight-bold bg-aliceblue" width="150">Shipper</td>\
                            <td>'+ rsp.shipper +'</td>\
                        </tr>\
                        <tr>\
                            <td class="font-weight-bold bg-aliceblue" width="150">Buyer</td>\
                            <td>'+ rsp.buyer +'</td>\
                        </tr>\
                        <tr>\
                            <td class="font-weight-bold bg-aliceblue" width="150">Courier</td>\
                            <td>'+ rsp.courier +'</td>\
                        </tr>\
                        <tr>\
                            <td class="font-weight-bold bg-aliceblue" width="150">Destination</td>\
                            <td>'+ rsp.country +'</td>\
                        </tr>\
                        <tr>\
                            <td class="font-weight-bold bg-aliceblue" width="150">Way Bill Number</td>\
                            <td>'+ (rsp.way_bill_number ?? '-') +'</td>\
                        </tr>\
                        <tr>\
                            <td class="font-weight-bold bg-aliceblue">Buyer Address</td>\
                            <td>'+ rsp.address +'</td>\
                        </tr>\
                    </table>\
                </div>\
            </div>\
            <div class="form-group row mb-0">\
                <div class="col-lg-12"><table class="table table-bordered fs-14">'+order_codes+'</table></div>\
            </div>';

            $("#courier_document_details_view").modal('show');
            $("#courier_document_details_view .modal-body").html(cont).addClass('text-left').removeClass('text-center');
        },
        error: function(err){
            console.log(err);
        }
    });
});

$(document).on("click", ".search-terms", function(){
    var spid = $("#spid").val();
    var rcid = $("#rcid").val();
    var ccid = $("#ccid").val();
    var wbno = $("#wbno").val();
    window.location = "{{ url('accounting/courier-document-approval') }}?spid="+spid+"&rcid="+rcid+"&ccid="+ccid+"&wbno="+wbno;
});

function afterModalTransition(e) {
  e.setAttribute("style", "display: none !important;");
}

$('#courier_document_details_view').on('hide.bs.modal', function (e) {
	setTimeout( () => afterModalTransition(this), 200);
});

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
            if (row.style.display !== 'none' && !row.classList.contains('hide-mobile')) {
                const cells = row.querySelectorAll('td');
                
                const layoutContainer = doc.createElement('div');
                layoutContainer.className = 'row-container iq-card iq-card-body mb-3';
                
                // Row 0: Shipper
                const rowDate = doc.createElement('div');
                rowDate.className = 'row';
                const piDateDiv = createCellDiv('Shipper', cells[1]?.innerHTML.trim(), 'left');
                rowDate.appendChild(piDateDiv);

                // Row 1: Buyer and Destination
                const row1 = doc.createElement('div');
                row1.className = 'row';
                const piNoDiv = createCellDiv('Byuer', cells[2]?.innerHTML.trim(), 'left');
                const unitDiv = createCellDiv('Destination', cells[3]?.innerHTML.trim(), 'right');
                row1.appendChild(piNoDiv);
                row1.appendChild(unitDiv);

                // Row 2: Order and WayBill
                const row2 = doc.createElement('div');
                row2.className = 'row';
                const supplierDiv = createCellDiv('Order', cells[4]?.innerHTML.trim(), 'left');
                const buyerDiv = createCellDiv('WayBill', cells[5]?.innerHTML.trim(), 'right');
                row2.appendChild(supplierDiv);
                row2.appendChild(buyerDiv);

                // Row 3: Courier, Created
                const row3 = doc.createElement('div');
                row3.className = 'row';
                const piQtyDiv = createCellDiv('Courier', cells[6]?.innerHTML.trim(), 'left');
                const piValueDiv = createCellDiv('Date', cells[7]?.innerHTML.trim(), 'right');
                row3.appendChild(piQtyDiv);
                row3.appendChild(piValueDiv);
                
                // Row 4: Action Buttons
                const row4 = doc.createElement('div');
                row4.className = 'text-center d-flex p-0 m-0';
                const actionButtons = cells[8]?.innerHTML.trim();
                const actionDiv = createFullWidthDiv(actionButtons);
                row4.appendChild(actionDiv);

                // Change the class of buttons with 'custom-mobile-btn'
                const buttons = row4.querySelectorAll('.custom-btn-mobile');
                buttons.forEach(button => {
                    button.classList.replace('btn-sm', 'btn-lg');
                    // button.classList.remove('mr-3');
                    button.classList.add('m-2');
                    button.style.justifySelf = 'stretch';
                    // button.classList.add('btn-block');
                    // button.style.margin = '5px';
                    button.style.padding = '10px';
                    button.style.width = `calc(90% / ${buttons.length})`;
                });

                // const popovers = row4.querySelectorAll('.popover-right');
                // popovers.forEach(item => {
                //     item.classList.replace('popover-right', 'popover');
                // });

                // const actionSection = row4.querySelectorAll('.action-section');
                // actionSection.forEach(item => {
                //     item.style.width = '100%';
                // });

                layoutContainer.appendChild(rowDate);
                layoutContainer.appendChild(row1);
                layoutContainer.appendChild(row2);
                layoutContainer.appendChild(row3);
                layoutContainer.appendChild(row4);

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

$(document).ready(function(){
    // Custom functions for mobile
    if (window.innerWidth <= 768){
        console.log('ready-mobile');

        // Make title smaller and add some margin below
        const cardTitle = document.querySelectorAll('.card-title');
        cardTitle.forEach(item => {
            item.style.fontSize = '16px';
        });

        // convert the table to cards 
        const cardContainer = customMobileTable(document.body.innerHTML);
        document.querySelector('.results-data-table').style.display = 'none';
        $("#result-data-cards-mobile").empty().html(cardContainer.innerHTML);
        
        // Hide the filter form
        const filterForm = document.querySelector('.filter-form-custom-container');
        filterForm.style.display = 'none';

        // Add some styling to the filter form
        filterForm.classList.add('mx-3', 'p-1');
        const filterItems = filterForm.querySelectorAll('.custom-mobile-filter-item');
        filterItems.forEach(item => {
            item.classList.add('mb-4');
        })
        const filterButtons = filterForm.querySelectorAll('.custom-form-button-mobile');
        filterButtons.forEach(item => {
            item.classList.add('btn-lg','m-1');
            item.style.width = `calc(50% / ${filterButtons.length})`;

            // button.classList.replace('btn-sm', 'btn-lg');
            //         // button.classList.remove('mr-3');
            //         button.classList.add('m-2');
            //         button.style.justifySelf = 'stretch';
                    
            //         // button.style.margin = '5px';
            //         item.style.padding = '10px';
            //         button.style.width = `calc(90% / ${buttons.length})`;
        })

        // Create a button for toggling the filter form
        const filterButton = document.createElement('button');
        filterButton.type = 'button';
        filterButton.className = 'btn btn-primary ml-0 mb-2';
        filterButton.innerHTML = '<i class="fa fa-filter"></i>';
        filterButton.setAttribute('data-toggle', 'modal');
        filterButton.setAttribute('data-target', '#filter-modal');
        filterButton.addEventListener('click', () => {
            const filterForm = document.querySelector('.filter-form-custom-container');
            filterForm.style.display = filterForm.style.display === 'none' ? 'block' : 'none';
        });

        const buttonDiv = document.getElementById('filter-button-div');
        buttonDiv.appendChild(filterButton);

        // // Create a modal for the filtering items
        // const filterItems = document.getElementById('filter-form-custom');
        // filterItems.classList.add('m-3', 'p-1');
        // filterItems.querySelectorAll('.custom-mobile-filter-item').forEach(item => {
        //     item.classList.add('mb-4');
        // })
        // const modal = document.createElement('div');
        // modal.className = 'modal fade';
        // modal.id = 'filter-modal';
        // modal.innerHTML = `
        //   <div class="modal-dialog modal-dialog-centered modal-lg navbar-modal" style="max-width: 95vw;">
        //     <div class="modal-content">
        //       <div class="modal-header">
        //         <h5 class="modal-title">Filter</h5>
        //         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        //           <span aria-hidden="true" style="font-size: 20px;">x</span>
        //         </button>
        //       </div>
        //       <div class="modal-body">
        //         ${filterItems.outerHTML}
        //       </div>
        //     </div>
        //   </div>
        // `;
        // document.body.appendChild(modal);
        // filterItems.style.display = 'none';
    }
});

</script>
@endpush
