@extends('merch.layout')
@section('title', 'PI List')


@section('main-content')
@push('css')
<style type="text/css">
    {{-- removing the links in print and adding each page header --}}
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
                <li class="top-nav-btn">
                    <a class="btn btn-sm btn-primary" href="{{ url('merch/proforma_invoice/form') }}"><i class="las la-plus"></i> Create PI</a>
                </li>
			</ul><!-- /.breadcrumb -->
		</div>

        @include('inc/message')
        <div class="panel">
            <!-- Widget Body -->
            <div class="panel-body">

                <div class="worker-list">
                    <table id="dataTables" class="table table-striped table-bordered table-responsive" style="display: block; white-space: nowrap; overflow-x: auto; width: 100%;">
                        <thead>
                            <tr class="warning">
                                <th width="4%">Sl</th>
                                <th width="15%">PI No</th>
                                <th width="15%">Supplier</th>
                                <th width="10%">PI Qty</th>
                                <th width="15%">Catrgory</th>
                                <th width="15%">Ship Mode</th>
                                <th width="15%">PI Date</th>
                                <th width="10%">Status</th>
                                <th width="10%">Action</th>
                        </thead>

                    </table>
                </div>
            </div><!-- /.Widget Body -->
        </div><!-- /.row -->
	</div>
</div>
@push('js')
<script type="text/javascript">
    $(document).ready(function() {
        var searchable = [1,2,3];
        // var selectable = [2];

        $('#dataTables').DataTable({
            order: [], //reset auto order
            processing: true,
            responsive: true,
            serverSide: true,
            pagingType: "full_numbers",
            ajax: '{!! url("merch/proforma_invoice/getPIListData") !!}',
            // dom: "<'row'<'col-sm-2'l><'col-sm-4'i><'col-sm-3 text-center'B><'col-sm-3'f>>tp",
            dom: 'lBfrtip',
            buttons: [
                {
                    extend: 'copy',
                    className: 'btn-sm btn-info',
                    title: 'Reservation List',
                    exportOptions: {
                        // columns: ':visible'
                        columns: [0,1,2,3,4,5,6,7]
                    },
                    footer:true,
                    header:false
                },
                {
                    extend: 'csv',
                    className: 'btn-sm btn-success',
                    title: 'Reservation List',
                    exportOptions: {
                        // columns: ':visible'
                        columns: [0,1,2,3,4,5,6,7]
                    },
                    footer: true,
                    header:false
                },
                {
                    extend: 'excel',
                    className: 'btn-sm btn-warning',
                    title: 'Reservation List',
                    exportOptions: {
                        // columns: ':visible'
                        columns: [0,1,2,3,4,5,6,7]
                    },
                    footer: true,
                    header:false
                },
                {
                    extend: 'pdf',
                    className: 'btn-sm btn-primary',
                    title: 'Reservation List',
                    exportOptions: {
                        // columns: ':visible'
                        columns: [0,1,2,3,4,5,6,7]
                    },
                    footer: true,
                    header:false
                },
                {
                    extend: 'print',
                    className: 'btn-sm btn-default',
                    title: 'Reservation List',
                    exportOptions: {
                        // columns: ':visible'
                        columns: [0,1,2,3,4,5,6,7],
                        stripHtml: false
                    },
                    footer: false
                }
            ],
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex' },
                { data: 'pi_no', name: 'pi_no' },
                { data: 'supplier', name: 'supplier' },
                { data: 'total_pi_qty', name: 'total_pi_qty'},
                { data: 'pi_category', name: 'pi_category' },
                { data: 'ship_mode', name: 'ship_mode' },
                { data: 'pi_date', name: 'pi_date' },
                { data: 'pi_status', name: 'pi_status' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            initComplete: function () {
                var api =  this.api();

                // Apply the search
                api.columns(searchable).every(function () {
                    var column = this;
                    var input = document.createElement("input");
                    input.setAttribute('placeholder', $(column.header()).text());
                    input.setAttribute('style', 'width: 110px; height:40px; border:1px solid whitesmoke;');

                    $(input).appendTo($(column.header()).empty())
                    .on('keyup', function () {
                        column.search($(this).val(), false, false, true).draw();
                    });

                    $('input', this.column(column).header()).on('click', function(e) {
                        e.stopPropagation();
                    });
                });
            }
        });
    });
    </script>
@endpush
@endsection
