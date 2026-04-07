@php
    if (request()->segment(2) == 'checking-info'){
        $layout = 'store_inventory.layout';
    }else{
        $layout = 'merch.layout';
    }
@endphp
@extends($layout)
@section('title', 'PI List')
@section('main-content')
@push('css')
<style type="text/css">
    a[href]:after { content: none !important; }
    thead {display: table-header-group;}

    /*making place holder custom*/
    input::-webkit-input-placeholder {
        color: black;
        font-weight: bold;
        font-size: 12px;
    }
    input:-moz-placeholder {
        color: black;
        font-weight: bold;
        font-size: 12px;
    }
    input:-ms-input-placeholder {
        color: black;
        font-weight: bold;
        font-size: 12px;
    }
    th{
        font-size: 12px;
        font-weight: bold;
    }
    .dropdown-menu{
      min-width: 60px !important;
    }

    .dropdown-toggle::after{
      display: none;
      content: "none";
    }
    #example th:nth-child(2) input{
      width: 60px !important;
    }
    #example th:nth-child(16) input{
      width: 60px !important;
    }
    #example th:nth-child(5) select{
      width: 150px !important;
    }
    #example th:nth-child(14) select{
      width: 90px !important;
    }
</style>
@endpush

<div class="main-content">
	<div class="main-content-inner">
		<div class="breadcrumbs ace-save-state" id="breadcrumbs">
			<ul class="breadcrumb">
				<li>
					<i class="ace-icon fa fa-home home-icon"></i>
					<a href="#">Proforma Invoice</a>
				</li>
				<li class="active">Proforma Invoice List</li>
                @if (request()->segment(2) != 'checking-info')
                <li class="top-nav-btn">
                    <a class="btn btn-sm btn-primary" href="{{ url('merch/new-pi/create') }}"><i class="las la-plus"></i> Create PI</a>
                </li>
                @endif
			</ul><!-- /.breadcrumb -->
		</div>

        @include('inc/message')
        <div class="panel">
            <!-- Widget Body -->
            <div class="panel-body">

                <div class="worker-list">
                    <table id="example" class="table table-striped table-bordered table-responsive" style="display: block; white-space: nowrap; overflow-x: auto; width: 100%;">
                        <thead>
                            <tr class="warning">
                                <th width="4%">SL</th>
                                <th width="15%">Buyer</th>
                                <th width="15%">PI No</th>
                                <th width="15%">Booking No</th>
                                <th width="15%">Sales Contract No</th>
                                <th width="15%">Supplier</th>
                                <th width="10%">PI Qty</th>
                                <th width="10%">PI Value</th>
                                <th width="15%">Category</th>
                                <th width="15%">Ship Mode</th>
                                <th width="15%">PI Date</th>
                                <th width="15%">PI Sent Date</th>
                                <th width="10%">BTB</th>
                                <th width="10%">Cons.</th>
                                <th width="10%">Status</th>
                                <th width="10%">PI Type</th>
                                <th width="10%">Creator</th>
                                <th width="10%">Action</th>
                        </thead>

                    </table>
                </div>
            </div><!-- /.Widget Body -->
        </div><!-- /.row -->
        {{-- show modal --}}
        <div class="modal fade apps-modal" id="operationModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;width: 45%;left: 15%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h4 class="font-weight-bold text-center" id="pi-info"> PI Files </h4>
                        <hr>
                        <div class="item_section">
                            <div id="content-result"></div>
                        </div>

                        {{-- <div class="row">
                            <div class="col-sm-6"></div>
                            <div class="col-sm-3">


                            </div>
                            <div class="col-sm-3">
                                <div class="submit-invoice invoice-save-btn pull-right">
                                    <button type="button" class="btn btn-outline-success"> <i class="fa fa-save"></i> Update &nbsp; </button>
                                </div>
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
	</div>
</div>
@include('merch.common.right-modal')
@include('common.drop-down-menu')
<div class="modal fade apps-modal delete-pi-modal" id="piDeleteModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabelpi" aria-hidden="true" data-backdrop="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="height: auto; width: 45%; left: 15%; background: #fff; box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 100px;">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
            <div class="content-area p-4">
                <form id="multi-file-upload-ajax" method="POST" action="javascript:void(0)" accept-charset="utf-8" enctype="multipart/form-data">
                    @csrf
                    <div class="col-md-12 text-center">
                        <h5 class="font-weight-bold">Are you sure you to delete PI <span id="pi_no"></span>?</h5>
                        <input type="hidden" id="pi_id" name="pi_id" />
                    </div>
                    <hr />
                    <div class="submit-invoice invoice-save-btn text-center">
                        <button type="button" onclick="$('.delete-pi-modal').modal('hide');" class="btn btn-outline-danger mr-3"><i class="lar la-times-circle"></i> Cancel</button>
                        <button type="button" onclick="deletePI()" class="btn btn-outline-success"><i class="las la-check-circle"></i> Yes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- send to Commercial or store Modal -->
<div class="modal fade" id="piSendModal" tabindex="-1" role="dialog" aria-labelledby="piSendModalTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">PI Send</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body " style="height:200px;padding-left:50px; padding-right:50px">
                <input type="hidden" value="" id="send_pi_id">
                <div class="d-flex justify-content-between" style="height: 100%; align-items: center;">
                    <div><button type="button" class="btn btn-outline-primary" id="pi_sent_store_btn" onClick="sendPI(3)"><i class="ace-icon fa fa-share-square-o"></i> &nbsp; &nbsp; Store  &nbsp; &nbsp;</button></div>
                    <div><button type="button" class="btn btn-outline-success" id="pi_sent_com_btn" onClick="sendPI(1)"><i class="ace-icon fa fa-share-square-o"></i> Commercial</button></div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- send to Commercial or store Modal -->
<!-- C&B Approval Modal -->
<div class="modal fade" id="cNbApprovalModal" tabindex="-1" role="dialog" aria-labelledby="cNbModalTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">PI C&B Stage</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body " style="height:200px;padding-left:50px; padding-right:50px">
                <input type="hidden" value="" id="select_pi_id">
                <div class="justify-content-between" style="height: 100%; align-items: center;">
                    <div class="row">
                        <div class="col">
                            <div class="form-group has-float-label">
                                <textarea id="c_n_b_comment" name="c_n_b_comment" rows="2" class="form-control" placeholder="Type your comments... "></textarea>
                                <label for="c_n_b_comment">Comments</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <button type="button" class="btn btn-outline-danger pull-left" id="c_n_b_reject" onClick="cNnApproval(2)"><i class="ace-icon fa fa-share-square-o"></i> Reject </button>
                        </div>
                        <div class="col">
                            <button type="button" class="btn btn-outline-success pull-right" id="c_n_b_approve" onClick="cNnApproval(1)"><i class="ace-icon fa fa-share-square-o"></i> Approve</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- C&B Approval Modal -->
@endsection
@push('js')
<script type="text/javascript">
    var dt;
    $(document).ready(function() {
        var searchable = [1,2,3,4,5,16];
        var selectable = [15];
        var dropdownList = {
			'15':['Block PI','Regular PI', 'RTGS PI', 'TT PI', 'TT FOC PI', 'Chemical PI', 'Machinery PI', 'Direct PI']
		};
        var exportCol = [0,1,2,3,4,5,6,7,8,9,10, 11];
        var exportColName = ['Sl', 'Buyer','PI No','Booking No','Sales Contract No', 'Supplier', 'PI Qty','PI Value','Category', 'Ship Mode', 'PI Date', 'PI Sent Date'];
        dt = $('#example').DataTable({
            order: [], //reset auto order
            lengthMenu: [[15, 25, 50, 100, -1], [15, 25, 50, 100, "All"]],
            processing: true,
            language: {
              processing: '<i class="fa fa-spinner fa-spin orange bigger-500" style="font-size:60px;margin-top:150px;z-index:100;"></i>'
            },
            responsive: true,
            serverSide: true,
            pagingType: "full_numbers",
            ajax: '{!! url("merch/proforma_invoice/getPIListData") !!}',
            // dom: "<'row'<'col-sm-2'l><'col-sm-4'i><'col-sm-3 text-center'B><'col-sm-3'f>>tp",
            dom: 'lBfrtip',
            buttons: [
                // {
                //     extend: 'copy',
                //     className: 'btn-sm btn-info',
                //     title: 'PI List',
                //     exportOptions: {
                //         // columns: ':visible'
                //         columns: [0,1,2,3,4,5,6,7,8,9,10]
                //     },
                //     footer:true,
                //     header:false
                // },
                {
                    extend: 'csv',
                    className: 'btn-sm btn-success',
                    title: 'PI List',
                    exportOptions: {
                        columns: exportCol,
                        format: {
                            header: function ( data, columnIdx ) {
                                return exportColName[columnIdx];
                            }
                        }
                    },
                    header: true,
                    footer: false,
                    "action": allExport,
                    messageTop: ''
                },
                {
                    extend: 'excel',
                    className: 'btn-sm btn-warning',
                    title: 'PI List',
                    exportOptions: {
                        columns: exportCol,
                        format: {
                            header: function ( data, columnIdx ) {
                                return exportColName[columnIdx];
                            }
                        }
                    },
                    header: true,
                    footer: false,
                    "action": allExport,
                    messageTop: ''
                },
                {
                    extend: 'pdf',
                    className: 'btn-sm btn-primary',
                    title: 'PI List',
                    exportOptions: {
                        columns: exportCol,
                        format: {
                            header: function ( data, columnIdx ) {
                                return exportColName[columnIdx];
                            }
                        }
                    },
                    header: true,
                    footer: false,
                    "action": allExport,
                    messageTop: ''
                },
                {
                    extend: 'print',
                    className: 'btn-sm btn-default',
                    title: 'PI List',
                    exportOptions: {
                        columns: exportCol,
                        format: {
                            header: function ( data, columnIdx ) {
                                return exportColName[columnIdx];
                            }
                        },
                        stripHtml: false
                    },
                    header: true,
                    footer: false,
                    "action": allExport,
                    messageTop: ''
                }
            ],
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex' },
                { data: 'buyer_name', name: 'buyer_name' },
                { data: 'pi_no', name: 'pi_no' },
                { data: 'booking_no', name: 'booking_no',orderable: false },
                { data: 'sales_contract_no', name: 'sales_contract_no',orderable: false },
                { data: 'supplier', name: 'supplier' },
                { data: 'total_pi_qty', name: 'total_pi_qty'},
                { data: 'total_pi_value', name: 'total_pi_value'},
                { data: 'pi_category', name: 'pi_category' },
                { data: 'ship_mode', name: 'ship_mode' },
                { data: 'pi_date', name: 'pi_date' },
                { data: 'pi_sent_date', name: 'pi_sent_date' },
                { data: 'btb_status', name: 'btb_status',orderable: false, searchable: false },
                { data: 'consignment_status', name: 'consignment_status',orderable: false, searchable: false },
                { data: 'status', name: 'status' ,orderable: false, searchable: false},
                { data: 'block_status', name: 'block_status' ,orderable: true, searchable: true},
                { data: 'creator', name: 'creator' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            initComplete: function () {   
                var api =  this.api();

                // Apply the search 
                api.columns(searchable).every(function () {
                    var column = this; 
                    var input = document.createElement("input"); 
                    input.setAttribute('placeholder', $(column.header()).text());
                    input.setAttribute('style', 'width: 120px; height:25px; border:1px solid whitesmoke;');

                    $(input).appendTo($(column.header()).empty())
                    .on('keyup', function (e) {
                        if(e.keyCode == 13){
                            column.search($(this).val(), false, false, true).draw();
                        }
                        // column.search($(this).val(), false, false, true).draw();
                    });

                    $('input', this.column(column).header()).on('click', function(e) {
                        e.stopPropagation();
                    });
                });
                api.columns(selectable).every( function (i, x) {
                    var column = this;

                    var select = $('<select style="width: 140px; height:25px; border:1px solid whitesmoke; font-size: 12px; font-weight:bold;"><option value="">'+$(column.header()).text()+'</option></select>')
                        .appendTo($(column.header()).empty())
                        .on('change', function(e){
                            var val = $.fn.dataTable.util.escapeRegex(
                                $(this).val()
                            );
                            
                            column.search(val ? '^'+val+'$' : '', true, false ).draw();
                            column.search(val ? val.toUpperCase().replace("'S","").replace( /&/g, '&amp;' ): '', true, false ).draw();
                            e.stopPropagation();
                        });

                    $.each(dropdownList[i], function(j, v) {
                        select.append('<option value="'+v+'">'+v+'</option>')
                    });
                // }, 1000);
                });
            }
        });
    });

    function sendToCommercialOrStore(id, status, block_status)
    {
        if(status>=5 || block_status==1){
            $("#pi_sent_store_btn").prop("disabled",true);
        }else{
            $("#pi_sent_store_btn").prop("disabled",false);
        }

        $('#pi_send_select').select2({
            dropdownParent: $('#piSendModal')
        });
        $('#send_pi_id').val(id);
        $('#piSendModal').modal("show");
    }
    function sendPI(pi_send){
        if (confirm("Are you sure?")) {
            let id = $('#send_pi_id').val();
            $.ajax({
                url : "{{ url('merch/proforma_invoice/transfer-to-commercial-or-store') }}/"+id+"/"+pi_send,
                type: 'get',
                success: function(data)
                {
                    $.notify(data.message,data.type);
                    if(data.type == 'success')
                    {
                        $('#piSendModal').modal("hide");
                        dt.ajax.reload(null, false);
                    }
                }
            });
        }
    
    }
    function cNnStage(id, status, block_status)
    {
        $('#select_pi_id').val(id);
        $('#cNbApprovalModal').modal("show");
    }
    function cNnApproval(status){
        if (confirm("Are you sure?")) {
            let id = $('#select_pi_id').val();
            let comment = $('#c_n_b_comment').val();
            let flag = 0;
            if(status === 2){
                if(comment === '' || comment === ' '){
                    flag = 1;
                    $.notify('Please type reject reason', 'error');
                }
            }

            if(flag == 0){
               $.ajax({
                    url : "{{ url('merch/proforma_invoice/c_n_b_approval') }}",
                    data:{
                        pi_id: id,
                        c_n_b_approval: status,
                        c_n_b_comment: comment
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    type: 'post',
                    success: function(data)
                    {
                        console.log(data);
                        $.notify(data.message,data.type);
                        if(data.type == 'success')
                        {
                            $('#cNbApprovalModal').modal("hide");
                            dt.ajax.reload(null, false);
                        }
                    }
                }); 
           }   
        }
    
    }
    function showOrderList(id)
    {
        $.ajax({
            url : "{{ url('merch/proforma_invoice/show-order-list') }}/"+id,
            type: 'get',
            success: function(data)
            {

                let html = `<table class="table table-bordered table-sm">
                    <thead>
                        <th class="bg-primary text-center">SL</th>
                        <th class="bg-primary text-center">Order No.</th>
                        <th class="bg-primary text-center">Unit</th>
                        <th class="bg-primary text-center">Buyer</th>
                        <th class="bg-primary text-center">Brand</th>
                        <th class="bg-primary text-center">Season</th>
                        <th class="bg-primary text-center">Style No.</th>
                        <th class="bg-primary text-center">Quantity</th>
                        <th class="bg-primary text-center">Delivery Date</th>
                        <th class="bg-primary text-center">FOB</th>
                    </thead>
                    <tbody>`;
                $(data.orders).each(function(index, value) {
                    html += `<tr>
                        <td class="text-center">${index+1}</td>
                        <td><a onClick="showPOList(${value.order_id})">${value.order_code}</a></td>
                        <td class="text-center">${value.buyer_name}</td>
                        <td class="text-center">${value.unit_name}</td>
                        <td class="text-center">${value.brand}</td>
                        <td class="text-center">${value.season_name}</td>
                        <td class="text-center">${value.stl_no}</td>
                        <td class="text-center">${value.order_qty}</td>
                        <td class="text-center">${value.delivery_date}</td>
                        <td class="text-center">${value.agent_fob}</td>
                        </tr>`;
                });
                html += `</tbody></table>`;
                $('#right_modal_item #content-result').empty().html(html);
                $('#modal-title-right').text(data.pi_no+' PI Order List');
                $('#right_modal_item').modal({
                    keyboard: false,
                    backdrop: 'static',
                });
            }
        });
    }
    function showPOList(id)
    {
        $.ajax({
            url : "{{ url('merch/proforma_invoice/show-order-po-list') }}/"+id,
            type: 'get',
            success: function(data)
            {

                let html = `<table class="table table-bordered table-sm">
                    <thead>
                       <tr>
                        <th>unit</th>
                        <th>order no</th>
                        <th>buyer</th>
                        <th>brand</th>
                        <th>buyer style</th>
                        <th>po no</th>
                        <th>country</th>
                        <th>po qty</th>
                        <th>color name</th><th data-v-0c6d8adf="" class="capitalize cursor-pointer text-center"><span data-v-0c6d8adf="">color qty</span> <span data-v-0c6d8adf="" class="dataTables_filter"><i data-v-0c6d8adf="" class="las la-sort-amount-up"></i></span></th><th data-v-0c6d8adf="" class="capitalize cursor-pointer text-center"><span data-v-0c6d8adf="">final inspection date</span> <span data-v-0c6d8adf="" class="dataTables_filter"><i data-v-0c6d8adf="" class="las la-sort-amount-up"></i></span></th><th data-v-0c6d8adf="" class="capitalize cursor-pointer text-center"><span data-v-0c6d8adf="">po ex fty</span> <span data-v-0c6d8adf="" class="dataTables_filter"><i data-v-0c6d8adf="" class="las la-sort-amount-up"></i></span></th><th data-v-0c6d8adf="" class="capitalize cursor-pointer text-center"><span data-v-0c6d8adf="">tod</span> <span data-v-0c6d8adf="" class="dataTables_filter"><i data-v-0c6d8adf="" class="las la-sort-amount-up"></i></span></th><th data-v-0c6d8adf="" class="capitalize cursor-pointer text-center"><span data-v-0c6d8adf="">cm</span> <span data-v-0c6d8adf="" class="dataTables_filter"><i data-v-0c6d8adf="" class="las la-sort-amount-up"></i></span></th><th data-v-0c6d8adf="" class="capitalize cursor-pointer text-center"><span data-v-0c6d8adf="">wash</span> <span data-v-0c6d8adf="" class="dataTables_filter"><i data-v-0c6d8adf="" class="las la-sort-amount-up"></i></span></th><th data-v-0c6d8adf="" class="capitalize cursor-pointer text-center"><span data-v-0c6d8adf="">wash type</span> <span data-v-0c6d8adf="" class="dataTables_filter"><i data-v-0c6d8adf="" class="las la-sort-amount-up"></i></span></th><th data-v-0c6d8adf="" class="capitalize cursor-pointer text-center"><span data-v-0c6d8adf="">fob</span> <span data-v-0c6d8adf="" class="dataTables_filter"><i data-v-0c6d8adf="" class="las la-sort-amount-up"></i></span></th><th data-v-0c6d8adf="" class="capitalize cursor-pointer text-center"><span data-v-0c6d8adf="">smv</span> <span data-v-0c6d8adf="" class="dataTables_filter"><i data-v-0c6d8adf="" class="las la-sort-amount-up"></i></span></th></tr>
                    </thead>
                    <tbody>`;
                if(data.purchase_orders.length > 0)
                {
                    $(data.purchase_orders).each(function(index, value) {
                        html += `<tr>
                            <td class="text-center">${index+1}</td>
                            <td><a onClick="showPOList(${value.order_id})">${value.order_code}</a></td>
                            <td class="text-center">${value.buyer_name}</td>
                            <td class="text-center">${value.unit_name}</td>
                            <td class="text-center">${value.brand}</td>
                            <td class="text-center">${value.season_name}</td>
                            <td class="text-center">${value.stl_no}</td>
                            <td class="text-center">${value.order_qty}</td>
                            <td class="text-center">${value.delivery_date}</td>
                            <td class="text-center">${value.agent_fob}</td>
                            </tr>`;
                    });
                }else{
                    html += `<tr>
                            <td class="text-center">No Data Found</td>
                            </tr>`;
                }

                html += `</tbody></table>`;
                $('#right_modal_item #content-result').empty().html(html);
                $('#modal-title-right').text(data.pi_no+' PI Order List');
                $('#right_modal_item').modal({
                    keyboard: false,
                    backdrop: 'static',
                });
            }
        });
    }

    $(document).on('click', '.edit-files', function(event) {
        event.preventDefault();
        let id = $(this).data('id');
        let no = $(this).data('pi-no');
        $("#pi-info").html(no+' - PI Files');
        $("#operationModal").modal('show');
        loadFile(id)
    });
    function deleteFile(id, piId) {
        if (confirm("Are you sure you want to delete?")) {
            var id = id;
            $.ajax({
                    url: '{{url("merch/proforma_invoice/deleteFile/")}}/'+id,
                    type: 'get',
                    success: function(response)
                    {
                        if(response.type === 'success'){
                            $.notify(response.message, response.type);
                            loadFile(piId)
                        }else{
                            $.notify(response.message, response.type);
                        }
                    },
                    error: function(reject)
                    {
                        console.log(reject);
                    }
                });

        }
        return false;
    }
    function loadFile(id) {
        $("#content-result").html('<div class="animationLoading m-0 pt-0" style="height: 180px;"><div id="four"></div><div id="five"></div><div id="six"></div></div>');
        $.ajax({
            type: "GET",
            url: '{{ url("/merch/pi-wise-files/") }}'+'/'+id,
            success: function(response)
            {
                if(response !== 'error'){
                    $("#content-result").html(response)
                }
            },
            error: function (reject) {

            }
        });
    }
    $(document).on('submit', '#multi-file-upload-ajax', function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        let TotalFiles = $('#files')[0].files.length; //Total files
        let files = $('#files')[0];
        let piId = $("#pi_id").val();
        for (let i = 0; i < TotalFiles; i++) {
            formData.append('files' + i, files.files[i]);
        }
        formData.append('TotalFiles', TotalFiles);
        formData.append('pi_id', piId);
        $.ajax({
            type:'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{ url('merch/pi-wise-files-store')}}",
            data: formData,
            cache:false,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: (data) => {
                if(data.type === 'success'){
                    loadFile(piId)
                }else{
                    $.notify(data.message, data.type);
                }
            },
            error: function(data){
                $.notify(data.responseJSON.errors.files[0], 'error');
            }
        });
    });
    function rollBackPI(pi)
    {
        $('#pi_no').text(pi);
        $('#pi_id').val(pi);
        $('.delete-pi-modal').modal({
            keyboard: false,
                backdrop: 'static',
        });

    }

    function deletePI()
    {
        if($('#pi_id').val())
        {
            $.ajax({
                url: "{{ url('merch/pi-delete') }}/"+$('#pi_id').val(),
                type: "GET",
                success: function(response){
                    
                    if(response.type == 'success')
                    {
                        $('#pi_no').text('');
                        $('#pi_id').val('');
                        $('.delete-pi-modal').modal('hide');

                    }
                    $.notify(response.message,response.type);
                    window.location.reload();
                }
            });
        }
    }
    </script>
@endpush
