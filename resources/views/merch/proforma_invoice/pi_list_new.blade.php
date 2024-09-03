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
    table#app-table tr th {
        padding: 3px 5px;
    }
    .modal-content {
        box-shadow: none !important;
    }
    li.style-notice-main::before {
      display: none;
    }
    strong.style-notice, strong.style-notice a, strong.style-notice i {
      display: inline-block;
      font-size: 14px;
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
                <li class="style-notice-main active text-center" style="flex-grow: 1; text-align: center;">
                    <strong class="style-notice text-danger">
                    <i class="las la-quote-left"></i> New version released of PI list. If you get any issue on this version <a class="text-primary" style="text-decoration: underline;" href="{{ url('merch/proforma_invoice_new') }}">click here</a>
                    to show previous version <i class="las la-quote-right"></i>
                    </strong>
                  </li>
                @if (request()->segment(2) != 'checking-info')
                <li class="top-nav-btn">
                    <a class="btn btn-sm btn-primary" href="{{ url('merch/pi/create') }}"><i class="las la-plus"></i> Create PI</a>
                </li>
                @endif
			</ul><!-- /.breadcrumb -->
		</div>

        @include('inc/message')
        <div class="panel">
            <!-- Widget Body -->
            <div class="panel-body">
                <pi-list
                    :buyer_list="{{ json_encode($buyer_list) }}"
                    :suppliers="{{ json_encode($suppliers) }}"
                    :shipmode="{{ json_encode($shipmode) }}"
                    :import_child_info="{{ json_encode($import_child_info) }}"
                    :send_to_commercial_or_store="{{ json_encode($send_to_commercial_or_store) }}"
                    :new_pi="{{ json_encode($new_pi) }}"
                    :edit_pi="{{ json_encode($edit_pi) }}"
                    :view_sales_contract="{{ json_encode($view_sales_contract) }}"
                    :view_booking="{{ json_encode($view_booking) }}"
                    :order_list="{{ json_encode($order_list) }}"
                    :delete_pi="{{ json_encode($delete_pi) }}"
                    :super_admin="{{ json_encode($super_admin) }}"
                    :edit_block_pi="{{ json_encode($edit_block_pi) }}"
                    :users="{{ json_encode($users) }}"
                    :user_id="{{ json_encode($user_id) }}"
                    :tt_approval="{{ json_encode($tt_approval) }}"
                />
            </div><!-- /.Widget Body -->
        </div><!-- /.row -->
        {{-- show modal --}}
        <div class="modal fade apps-modal" id="operationModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;width: 45%;left: 15%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-5">
                        <h4 class="font-weight-bold text-center" id="pi-info"> PI Files </h4>
                        <hr>
                        <div class="item_section">
                            <div id="content-result"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
	</div>
</div>
@include('merch.common.right-modal')
@include('common.drop-down-menu')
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
    </script>
@endpush
