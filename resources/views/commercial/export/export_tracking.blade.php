@extends('commercial.layout')
@section('title', 'Export L/C Entry')
@push('css')
<style type="text/css">

.fa-check{
	text-align: center;
    color: #07bf16;
    font-size: 20px;
    vertical-align: middle;
}
.btn{
	padding: 0px 4px;
}
#dataTables td, #dataTables th{
	vertical-align: middle;
	text-align: center;
	padding: 15px 0;
}	
.dataTables_wrapper .dt-buttons {
    float:right;
    text-align:center;
}
.dataTables_length{
    float:left;
}
.dataTables_filter{
    display: none;
}
/*.btn-danger:after {
    content: '+';
    bottom: 1px;
    position: relative;
    right: 16px;
    color: #ff0000;
    font-size: 13px;
}*/
#dataTables{width: 100%!important;}
@media only screen and (max-width: 919px) {
    #dataTables{display: block; white-space: nowrap; width: 100%; overflow-x: auto;}
}
@media only screen and (max-width: 500px) {
    .dataTables_wrapper .dt-buttons {float: left; text-align: center;}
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
                    <a href="#"> Commercial </a>
                </li>
                <li class="active"> Export Progress</li>
            </ul><!-- /.breadcrumb -->
        </div>

        <!-- PAGE CONTENT BEGINS -->
        <div class="page-content">
            <div class="row">
            	<div class="panel panel-success open-details" data-type="lc" >
                        
                    <div class="panel-heading">
                        <h1 class="panel-title" style="padding:5px;">
                                Export Invoice Progress
                        </h1>
                    </div>
                    <div class="panel-body">
						<table id="dataTables" class="table  table-bordered table-striped" style="white-space:nowrap">
						<thead>
						    <tr class="warning" style="text-align:center;">
						        <th>Invoice No</th>
						        <th>Order Code</th>
						        <th>Data Entry <br> 1A</th>
						        <th>L/C Entry<br>Update 2</th>
						        <th>L/C Entry<br>Update 3</th>
						        <th>L/C Entry<br>Update 5</th>
						        <th>Fabric <br> Consumption<br> Entry</th>
						        <th>Freight <br> Charge</th>
						        <th>Export Bill <br> (Air)</th>
						        <th>Export Bill <br> (Sea)</th>
						        <th>Cash <br>Incentive</th>
						        <th>Export PRC <br>Correction</th>
						    </tr>
						</thead>
						</table>
					</div>
				</div>
            </div>
        </div>
    </div>
</div>
@push('js')
<script type="text/javascript">
var searchable = [0,1];
    var selectable = []; //use 4,5,6,7,10,11,....and * for all
    var dropdownList = {
    };

$('#dataTables').DataTable({
        order: [], //reset auto order
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        processing: true,
        responsive: false,
        serverSide: true,
        language: {
          processing: '<i class="ace-icon fa fa-spinner fa-spin orange bigger-500" style="font-size:60px;margin-top:50px;"></i>'
            },
        scroller: {
            loadingIndicator: false
        },
        pagingType: "full_numbers",
            ajax: {
                url: '{!! url("commercial/export/invoice_progress") !!}',
                data: {},
                type: "get",
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            },
        dom: 'lBfrtip', 
        "columnDefs": [
        	{ "width": "10%", "targets": [0,1] },
			{ "width": "8%","orderable": false, "targets": [2,3,4,5,6,7,8,9,10,11] }
    	],
        "drawCallback": function( settings ) {
			$('[data-toggle="tooltip"]').tooltip();
		},
        columns: [
            { data: 'inv_no', name: 'inv_no' },
            { data: 'order_code', name: 'order_code' },
            { data: 'screen1', name: 'screen1'},
            { data: 'screen2', name: 'screen2' },
            { data: 'screen3', name: 'screen3' },
            { data: 'screen5', name: 'screen5' },
            { data: 'fabric', name: 'fabric' },
            { data: 'freight', name: 'freight' },
            { data: 'bill_air', name: 'bill_air' },
            { data: 'bill_sea', name: 'bill_sea' },
            { data: 'cash', name: 'cash' },
            { data: 'exp_prc', name: 'exp_prc' }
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
     
</script>
@endpush
@endsection