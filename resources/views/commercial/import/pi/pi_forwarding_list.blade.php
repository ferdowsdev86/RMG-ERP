@extends('commercial.index')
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
</style>
@endpush
@section('content')
<div class="main-content">
	<div class="main-content-inner">
		<div class="breadcrumbs ace-save-state" id="breadcrumbs">
			<ul class="breadcrumb">
				<li> 
					<i class="ace-icon fa fa-home home-icon"></i>
					<a href="#">Proforma Invoice</a>
				</li>  
				<li class="active">Proforma Invoice List</li>
			</ul><!-- /.breadcrumb --> 
		</div>

		<div class="page-content">
            <div class="row">
                <!-- Widget Header -->
                
                <!-- Widget Body -->
                <div class="panel-body">

                    @include('inc/message')
                    <div class="widget-header text-right">
                        <a type="button" class="btn btn-primary btn-xs" href="{{ url('commercial/import/pi/pi_forwarding/') }}">Add PI Forwarding</a>
                    </div> 
                    <br>
                    <div class="worker-list">
                        <table id="dataTables" class="table table-striped table-bordered table-responsive">
                            <thead>
                                <tr class="warning">
                                    <th>Sl</th>
                                    <th>Ref No</th>
                                    <th>File No</th>
                                    <th>Supplier</th>
                                    <th>PI</th>
                                    <th>LCA No</th>
                                    <th>L/C Amount</th>
                                    <th>Currency</th>
                                    <th>Cover Date</th>
                                    <th>Shipment Date</th>
                                    <th>Expiry Date </th>                                  
                                    <th>Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div><!-- /.Widget Body -->
            </div><!-- /.row -->
		</div><!-- /.page-content -->
	</div>
</div>
<script type="text/javascript">
$(document).ready(function() {
    var searchable = [1,2,3];
    // var selectable = [2]; 

    $('#dataTables').DataTable({
        order: [], //reset auto order
        processing: true,
        responsive: false,
        serverSide: true,
        pagingType: "full_numbers",
        ajax: '{!! url("commercial/import/pi/pi_forwarding-list-data") !!}',
        dom: "<'row'<'col-sm-2'l><'col-sm-4'i><'col-sm-3 text-center'B><'col-sm-3'f>>tp", 
        buttons: [
            {
                extend: 'copy', 
                className: 'btn-sm btn-info',
                title: 'Reservation List',
                exportOptions: {
                    // columns: ':visible'
                    columns: [0,1,2,3,4,5,6,7,8,9]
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
                    columns: [0,1,2,3,4,5,6,7,8,9]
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
                    columns: [0,1,2,3,4,5,6,7,8,9]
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
                    columns: [0,1,2,3,4,5,6,7,8,9]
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
                    columns: [0,1,2,3,4,5,6,7,8,9],
                    stripHtml: false
                },
                footer: false 
            } 
        ],
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex' },
            { data: 'ref_no', name: 'ref_no' },
            { data: 'file_no', name: 'file_no' },
            { data: 'supplier', name: 'supplier' },
            { data: 'pi', name: 'pi' },
            { data: 'lca_no', name: 'lca_no' },
            { data: 'lc_amount', name: 'lc_amount'},
            { data: 'lc_currency', name: 'lc_currency' },
            { data: 'cover_date', name: 'cover_date' },
            { data: 'shipment_date', name: 'shipment_date' },
            { data: 'expiry_date', name: 'expiry_date' },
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
@endsection