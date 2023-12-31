@extends('store_inventory.layout')
@section('title', 'Issue List')
@section('main-content')
@push('css')
<style type="text/css">
    #example th:nth-child(2) input, #example th:nth-child(3) input{
      width: 50px !important;
    }
    #example th:nth-child(4) input{
      width: 160px !important;
    }
    #example th:nth-child(5) input, #example th:nth-child(6) input{
      width: 80px !important;
    }
    .invoiceBody {
        margin-top: 10px;
        background: #eee;
        padding: 10px;
    }
</style>
@endpush

<div class="main-content">
	<div class="main-content-inner">
		<div class="breadcrumbs ace-save-state" id="breadcrumbs">
			<ul class="breadcrumb">
				<li>
					<i class="ace-icon fa fa-home home-icon"></i>
					<a href="#">Store Inventory</a>
				</li>
				<li class="active">Direct Issue List</li>
                <li class="top-nav-btn">
                    <a class="btn btn-sm btn-primary" href="{{ url('store_inventory/direct-issue/create') }}"><i class="las la-plus"></i> Issue Create</a>
                </li>
			</ul><!-- /.breadcrumb -->
		</div>

        <div class="panel">
            <!-- Widget Body -->
            <div class="panel-body">

                <div class="worker-list">
                    <table id="example" class="table table-striped table-bordered table-responsive" style="display: block; white-space: nowrap; overflow-x: auto; width: 100%;">
                        <thead>
                            <tr class="warning">
                                <th width="4%">SL</th>
                                <th width="5%">Unit</th>
                                <th width="5%">Buyer</th>
                                <th width="10%">Style No</th>
                                <th width="7%">Requisition No</th>
                                <th width="7%">Issue No</th>
                                <th width="7%">Issue Date</th>
                                <th width="20%">Items</th>
                                <th width="5%">Qty</th>
                                <th width="8%">Issue By</th>
                                <th width="8%">Issued Department</th>
                                <th width="8%">Issue To</th>
                                <th width="5%">Action</th>
                        </thead>

                    </table>
                </div>
            </div><!-- /.Widget Body -->
        </div><!-- /.row -->
	</div>
</div>
<!-- open modal -->
<div class="modal fade apps-modal" id="itemsModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content"
            style="height:auto; width: 60%; left: 10%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 100px;">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
            <div class="content-area pt-4 pl-4 pb-0" >
                <h4 class="font-weight-bold text-left">
                    Issue Details 
                    <!-- print area -->
                    <button type="button" class="btn btn-xs btn-primary" onclick="printFunction()" tabindex="0"><i class="fa fa-print"></i> Print</button>

                </h4>
            </div>
            <hr>
            <div class="modal-body-content" id="printId"></div>
        </div>
        
    </div>
</div>
@endsection
@push('js')
<script type="text/javascript">
    var dt;
    $(document).ready(function() {
        var searchable = [1,2,3,4,5,6];
        var selectable = [];
        var dropdownList = {};
        var exportCol = [0,1,2,3,4,5,6,7,8,9];
        var exportColName = ['Sl','Unit','Buyer','Style No', 'Issue No', 'Requisition No', 'Issue Date','Items', 'Total quantity','Issue By'];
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
            ajax: '{!! url("store_inventory/get-direct-issue-list/$type") !!}',
            dom: 'lBfrtip',
            buttons: [
                {
                    extend: 'csv',
                    className: 'btn-sm btn-success',
                    title: 'Issue List',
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
                    title: 'Issue List',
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
                    title: 'Issue List',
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
                    title: 'Issue List',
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
                { data: 'unit_name', name: 'unit_name' },
                { data: 'buyer_name', name: 'buyer_name',orderable: false },
                { data: 'style_no', name: 'style_no',orderable: false },
                { data: 'requisition_no', name: 'requisition_no' },
                { data: 'issue_no', name: 'issue_no' },
                { data: 'issue_date', name: 'issue_date'},
                { data: 'items', name: 'items'},
                { data: 'total_qty', name: 'total_qty'},
                { data: 'issue_by', name: 'issue_by' },
                { data: 'issued_department', name: 'issued_department' },
                { data: 'issue_to', name: 'issue_to' },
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
            }
        });
    });
    $(document).on('click', '.open-modal', function(event) {
        $("#itemsModal").modal('show');
        $('.modal-body-content').html(loaderContent);
        let id = $(this).data('id');
        $.ajax({
            url: '{{ url("store_inventory/direct-issue/") }}/'+id,
            type: 'get',
            success: function(response)
            {   
                $('.modal-body-content').html(response);
            },
            error: function(reject)
            {
                $.notify(reject, 'error');
            }
        });
    });

     function printFunction() {
                var base_url = window.location.origin;
                var print = new SimplePrint({
                    styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/store/direct-issue-report.css"],
                });

                print.render(document.getElementById("printId"));
            }

    </script>
@endpush
