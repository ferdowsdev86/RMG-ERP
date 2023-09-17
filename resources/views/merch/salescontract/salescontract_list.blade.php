@extends('merch.layout') 
@section('title', 'Contract Sales List') 
@section('main-content') 
@push('css')
<style>
    a[href]:after {
        content: none !important;
    }

    thead {
        display: table-header-group;
    }

    th {
        font-size: 12px;
        font-weight: bold;
    }

    #example th:nth-child(2) input {
        width: 100% !important;
    }

    #example th:nth-child(3) input {
        width: 55px !important;
    }

    #example th:nth-child(4) input {
        width: 100% !important;
    }
    #example th:nth-child(5) input {
        width: 100% !important;
    }

    #example th:nth-child(6) input {
        width: 100% !important;
    }
    #example th:nth-child(7) input {
        width: 100% !important;
    }

    #example th:nth-child(8) input {
        width: 100% !important;
    }
    /* #example th:nth-child(9) input {
        width: 100% !important;
    }
    #example th:nth-child(10) input {
        width: 100% !important;
    } */

    .custom-label-warning {
        background: orange !important;
        color: #fff !important;
    }
    .custom-label-success {
        background: #2fa360 !important;
        color: #fff !important;
    }

    .text-warning {
        color: #c49090 !important;
    }

    table.dataTable thead > tr > td.sorting,
    table.dataTable thead > tr > td.sorting_asc,
    table.dataTable thead > tr > td.sorting_desc,
    table.dataTable thead > tr > th.sorting,
    table.dataTable thead > tr > th.sorting_asc,
    table.dataTable thead > tr > th.sorting_desc {
        padding-right: 16px;
    }
    .dropdown-menu {
        min-width: 60px !important;
    }

    .dropdown-toggle::after {
        display: none;
        content: "none";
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

                <li class="active">Contract Sales List</li>
            </ul>
            <!-- /.breadcrumb -->
        </div>

        <div class="page-content">
            <div class="">
                <div class="panel panel-info">
                    <div class="panel-body">
                        @include('inc/message')
                        <div class="row">
                            <div class="col-xs-12 table-responsive">
                                <table id="example" class="table table-striped table-bordered" style="display: block; overflow-x: auto; width: 100%;">
                                    <thead>
                                        <tr>
                                            <th width="5%">SL</th>
                                            <th width="10%">Export LC / Contract No</th>
                                            <th width="5%">File No</th>
                                            <th width="10%">Buyer</th>
                                            <th width="15%">Unit</th>
                                            <th width="5%">Quantity</th>
                                            <th width="10%">Value</th>
                                            <th width="10%">Issue Date</th>
                                            <th width="5%">Latest<br>Amendment</th>
                                            <th width="10%">Amendment <br> Date</th>
                                            <th width="5%">BTB Value</th>
                                            <th width="5%">Value<br>Used (%)</th>
                                            <th width="5%">Status</th>
                                            <th width="5%">Action</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                            <!-- /.col -->
                        </div>
                        <!-- /.row -->
                    </div>
                    <!-- /.page-content -->
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade apps-modal delete-contract-modal" id="operationModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="height: auto; width: 45%; left: 15%; background: #fff; box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 100px;">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
            <div class="content-area p-4">
                <form id="multi-file-upload-ajax" method="POST" action="javascript:void(0)" accept-charset="utf-8" enctype="multipart/form-data">
                    @csrf
                    <div class="col-md-12 text-center">
                        <h5 class="font-weight-bold">Are you sure you to delete contract <span id="contract_no"></span>?</h5>
                        <input type="hidden" id="delete_contract_id" name="contract_id" />
                    </div>
                    <hr />
                    <div class="submit-invoice invoice-save-btn text-center">
                        <button type="button" onclick="$('.delete-contract-modal').modal('hide');" class="btn btn-outline-danger mr-3"><i class="lar la-times-circle"></i> Cancel</button>
                        <button type="button" onclick="deleteContract()" class="btn btn-outline-success"><i class="las la-check-circle"></i> Yes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@include('merch.common.right-modal')
@include('common.drop-down-menu')
@push('js')
<script type="text/javascript">
            var dt;
            $(document).ready(function () {
                var searchable = [1,2, 4, 3,5, 6,7];
                var selectable = [];
                var exportColName = ['Sl','Export LC / Contract No','File','Buyer', 'Unit', 'Contract Qty', 'Contract Value','Issue Date','Last Amendment No', 'Amendment Date'];
                var dropdownList = {

                    '2': [@foreach($buyer as $e) <?php echo "\"$e\"," ?> @endforeach],
                    '3': [@foreach($unit as $e) <?php echo "\"$e\"," ?> @endforeach],
                    '7': ['ELC', 'Contract'],
                };
                var exportCol = [0,1,2,3,4,5,6,7,8,9];
                dt =  $('#example').DataTable({
                    order: [], //reset auto order
                    processing: true,
                    responsive: false,
                    serverSide: true,
                    pagingType: "full_numbers",
                    language: {
                        processing: '<i class="fa fa-spinner fa-spin f-60" style="font-size:60px;margin-top:50px;z-index:100;"></i>'
                    },
                    dom: "lBftrip",
                    ajax: '{!! url("merch/sales_contract/sales_contract_get_data") !!}',
                    columns: [

                        { data: 'DT_RowIndex', name: 'DT_RowIndex' },
                        {data: 'lc_contract_no', name: 'lc_contract_no'},
                        {data: 'file_no', name: 'file_no'},
                        {data: 'b_name', name: 'b_name'},
                        {data: 'hr_unit_name', name: 'hr_unit_name'},
                        {data: 'contract_qty', name: 'contract_qty'},
                        {data: 'contract_value', name: 'contract_value'},
                        {data: 'contract_issue_date', name: 'contract_issue_date'},
                        {data: 'latest_amend_no', name: 'latest_amend_no'},
                        {data: 'amend_date', name: 'amend_date'},
                        {data: 'btb_value', name: 'btb_value'},
                        {data: 'percentage', name: 'percentage'},
                        {data: 'buyer_status', name: 'buyer_status'},
                        {data: 'action', name: 'action', orderable: false, searchable: false},
                    ],
                    buttons: [
                        
                        {
                            extend: 'csv',
                            className: 'btn-sm btn-success',
                            header: true,
                            footer: false,
                            title: 'Sales contract list',
                            exportOptions: {
                                columns: exportCol,
                                format: {
                                    header: function ( data, columnIdx ) {
                                        return exportColName[columnIdx];
                                    }
                                }
                            },
                            "action": allExport,
                            messageTop: ''
                        },
                        {
                            extend: 'excel',
                            className: 'btn-sm btn-warning',
                            header: true,
                            footer: false,
                            title: 'Sales contract list',
                            exportOptions: {
                                columns: exportCol,
                                format: {
                                    header: function ( data, columnIdx ) {
                                        return exportColName[columnIdx];
                                    }
                                }
                            },
                            "action": allExport,
                            messageTop: ''
                        },
                        {
                            extend: 'pdf',
                            className: 'btn-sm btn-primary',
                            header: true,
                            footer: false,
                            exportOptions: {
                                columns: exportCol,
                                format: {
                                    header: function ( data, columnIdx ) {
                                        return exportColName[columnIdx];
                                    }
                                }
                            },
                            "action": allExport,
                            messageTop: ''
                        },
                        {
                            extend: 'print',
                            className: 'btn-sm btn-default',
                            header: true,
                            footer: false,
                            exportOptions: {
                                columns: exportCol,
                                format: {
                                    header: function ( data, columnIdx ) {
                                        return exportColName[columnIdx];
                                    }
                                }
                            },
                            "action": allExport,
                            messageTop: ''
                        }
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

            function sendToCommercial(id)
            {

                $.ajax({
                    url : "{{ url('merch/sales_contract/transfer_to_commercial') }}/"+id,
                    type: 'get',
                    success: function(data)
                    {
                        $.notify(data.message,data.type);
                        if(data.type == 'success')
                        {
                            dt.ajax.reload(null, false);
                        }
                    }
                });


            }
    function showExportList(id,lc_contract_no)
    {
        $.ajax({
            url : "{{ url('merch/sales_contract/export_list') }}/"+id,
            type: 'get',
            success: function(data)
            {

                let html = `<table class="table table-bordered table-sm">
                    <thead>
                        <th class="bg-primary text-center">SL</th>
                        <th class="bg-primary text-center">File No.</th>
                        <th class="bg-primary text-center">Invoice No.</th>
                        <th class="bg-primary text-center">Invoice Date</th>
                        <th class="bg-primary text-center">Exp No.</th>
                        <th class="bg-primary text-center">Exp Date</th>
                        <th class="bg-primary text-center">Buyer</th>
                    </thead>
                    <tbody>`;
                if(data.items.length > 0)
                {
                    $(data.items).each(function(index, value) {
                        html += `<tr>
                            <td class="text-center">${index+1}</td>
                            <td>${value.file_no}</td>
                            <td class="text-center">${value.invoice_no}</td>
                            <td class="text-center">${value.invoice_date}</td>
                            <td class="text-center">${value.exp_no}</td>
                            <td class="text-center">${value.exp_date}</td>
                            <td class="text-center">${value.b_name}</td>
                            </tr>`;
                    });

                }else{
                    html += `<tr><td colspan="7" class="text-center">No Data Found</td></tr>`;
                }

                html += `</tbody></table>`;
                $('#right_modal_item #content-result').empty().html(html);
                $('#modal-title-right').text(data.lc_no+' Export List');
                $('#right_modal_item').modal({
                    keyboard: false,
                    backdrop: 'static',
                });
            }
        });
    }
    function showBTBList(id,lc_contract_no)
    {
        $.ajax({
            url : "{{ url('merch/sales_contract/btb_list') }}/"+id,
            type: 'get',
            success: function(data)
            {

                let html = `<table class="table table-bordered table-sm">
                    <thead>
                        <th class="bg-primary text-center">SL</th>
                        <th class="bg-primary text-center">File No.</th>
                        <th class="bg-primary text-center">LC No.</th>
                        <th class="bg-primary text-center">LC Date</th>
                        <th class="bg-primary text-center">Supplier</th>
                        <th class="bg-primary text-center">Bank</th>
                        <th class="bg-primary text-center">LC Type</th>
                    </thead>
                    <tbody>`;
                if(data.items.length > 0)
                {
                    $(data.items).each(function(index, value) {
                        html += `<tr>
                            <td class="text-center">${index+1}</td>
                            <td>${value.file_no}</td>
                            <td class="text-center">${value.lc_number}</td>
                            <td class="text-center">${value.lc_date}</td>
                            <td class="text-center">${value.sup_name}</td>
                            <td class="text-center">${value.bank_name}</td>
                            <td class="text-center">${value.lc_status}</td>
                            </tr>`;
                    });

                }else{
                    html += `<tr><td colspan="7" class="text-center">No Data Found</td></tr>`;
                }

                html += `</tbody></table>`;
                $('#right_modal_item #content-result').empty().html(html);
                $('#modal-title-right').text(data.lc_no+' BTB List');
                $('#right_modal_item').modal({
                    keyboard: false,
                    backdrop: 'static',
                });
            }
        });
    }

    function rollBackSalesContract(contract_id)
    {
      $('#contract_no').text($("#delete_contract_"+contract_id).data("contract_no"));
      $('#delete_contract_id').val(contract_id);

      $('.delete-contract-modal').modal({
        keyboard: false,
            backdrop: 'static',
      });

    }

    function deleteContract()
    {
      if($('#delete_contract_id').val())
      {
        $.ajax({
            url: "{{ url('merch/sales_contract/sales_contract_delete') }}/"+$('#delete_contract_id').val(),
            type: "GET",
            success: function(response){
                if(response.status == 'success')
                {
                  $('#contract_no').text('');
                  $('#delete_contract_id').val('');
                  $('.delete-contract-modal').modal('hide');
                  window.location.reload();
                }
                $.notify(response.message,response.status);
            }
        });
      }
    }
</script>
@endpush @endsection
