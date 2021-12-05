@extends('commercial.layout')
@section('title', 'Sales Contract List')
@section('main-content')
<<<<<<< HEAD
<div class="main-content">
	<div class="main-content-inner">
		<div class="breadcrumbs ace-save-state" id="breadcrumbs">
			<ul class="breadcrumb">
				<li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Commercial</a>
                </li>
                <li>
                    <a href="#">Export </a>
                </li>
				<li class="active">Contract Sales List</li>
			</ul><!-- /.breadcrumb -->
		</div>



        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <div class="page-content">
                    <div class="page-header">
                        <h1>Commercial <small><i class="ace-icon fa fa-angle-double-right"></i> Contract Sales List </small></h1>
                    </div>

                    @include('inc/message')
                    <div class="row">
                        {{-- <div class="col-xs-12 table-responsive"> --}}
                        <div class="col-md-12">
                            <table id="dataTables" class="table table-striped table-bordered table-responsive " >
                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Export LC / Contract No</th>
                                        <th>Buyer</th>
                                        <th>Unit</th>
                                        <th>Contract Number By</th>
                                        <th>Contract Qty</th>
                                        <th>ELC Date</th>
                                        <th>LC Type</th>
                                        <th>Action</th>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>SL</th>
                                            <th>Export LC / Contract No</th>
                                            <th>Buyer</th>
                                            <th>Unit</th>
                                            <th>Contract Number By</th>
                                            <th>Contract Qty</th>
                                            <th>ELC Date</th>
                                            <th>LC Type</th>
                                            <th>Action</th>
                                        </tfoot>
                                    </table>
                                </div><!-- /.col -->
                            </div><!-- /.row -->
                        </div><!-- /.page-content -->
                    </ul><!-- /.breadcrumb -->
                </div>



		
	</div>
</div>
=======
@push('css')
  <style>
    a[href]:after { content: none !important; }
    thead {display: table-header-group;}
    th{
        font-size: 12px;
        font-weight: bold;
    }

    
    #example th:nth-child(3) input{
      width: 90% !important;
    }
    #example th:nth-child(5) input{
      width: 90% !important;
    }
    #example th:nth-child(4) input{
      width: 90% !important;
    } 
    #example th:nth-child(6) select{
      width: 90% !important;
    }
    #example th:nth-child(7) input{
      width: 90% !important;
    }
    #example th:nth-child(8) input{
      width: 90% !important;
    }
    #example th:nth-child(9) input{
      width: 80% !important;
    }
    
    
    .text-warning {
        color: #c49090!important;
    }
    table.dataTable thead>tr>td.sorting, table.dataTable thead>tr>td.sorting_asc, table.dataTable thead>tr>td.sorting_desc, table.dataTable thead>tr>th.sorting, table.dataTable thead>tr>th.sorting_asc, table.dataTable thead>tr>th.sorting_desc {
        padding-right: 16px;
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
          <div class="col">
              <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                  <ul class="breadcrumb">
                      <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Commercial</a>
                    </li>
                    <li>
                        <a href="#">Export </a>
                    </li>
                     <li class="active">Contract Sales List</li>
                </ul><!-- /.breadcrumb -->
       
              </div>
              
              <div class="panel">

                <div class="panel-body">
                  <div class="style_section">

                    <div class="worker-list">
                        <table id="example" class="table table-striped table-bordered table-head" style="display: block;overflow-x: auto;width: 100%;" border="1">
                            <thead>
                                <tr>
                                    <th width="10%">SL</th>
                                    <th width="10%">Export LC / Contract No</th>
                                    <th width="10%">Buyer</th>
                                    <th width="10%">Unit</th>
                                    <th width="10%">Contract Number By</th>
                                    <th width="10%">Contract Qty</th>
                                    <th width="10%">ELC Date</th>
                                    <th width="10%">LC Type</th>
                                    <th width="10%">Action</th>
                                  </tr>  

                        </table>
                    </div><!-- /.col -->
                  </div>
                </div>
              </div>
          </div>
      </div>
  </div>

{{-- @include('merch.common.list-page-freeze') --}}
@push('js')
>>>>>>> d5f6b840decf86875a90588bc017f95278527100
<script type="text/javascript">

$(document).ready(function(){ 
    // var selectable = [5];
    var exportColName = ['SL','Export LC / Contract No','Buyer', 'Unit', 'Contract Number By','Contract Qty','ELC Date', 'LC Type'];
    var searchable = [1,4,5,6];
    var selectable = [2,3,7];

    var dropdownList = {

        '2' :[@foreach($buyer as $e) <?php echo "\"$e\"," ?> @endforeach],
        '3' :[@foreach($unit as $e) <?php echo "\"$e\"," ?> @endforeach],
        '7' :['ELC', 'Contract'],
    };
    var exportCol = [0,1,2,3,4,5,6,7,8];
    var dt = $('#example').DataTable({
        responsive: true,
          order: [], //reset auto order
          processing: true,
          language: {
              processing: '<i class="fa fa-spinner fa-spin orange bigger-500" style="font-size:60px;margin-top:50px;z-index:100;"></i>'
          },
          responsive: true,
          serverSide: true,
          pagingType: "full_numbers", 
          ajax: {
               url: '{!! url("commercial/export/sales_contract/sales_contract_get_data") !!}',
               type: "get",
               headers: {
                     'X-CSRF-TOKEN': '{{ csrf_token() }}'
               } 
          }, 
          dom: "lBftrip",
          buttons: [   
              {
                  extend: 'csv', 
                  className: 'btn btn-sm btn-success',
                  title: 'Style list',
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
                  extend: 'pdf', 
                  className: 'btn btn-sm btn-primary', 
                  title: 'Style list',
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
                  className: 'btn btn-sm btn-default',
                  title: '',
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
                  messageTop: customReportHeader('Style list', { })
              } 
          ],
          columns: [
              {data: 'serial_no', name: 'serial_no'},
              {data: 'lc_contract_no',  name: 'lc_contract_no'},
              {data: 'b_name', name: 'b_name'},
              {data: 'hr_unit_name', name: 'hr_unit_name'},
              {data: 'contract_no_by',  name: 'contract_no_by'},
              {data: 'contract_qty', name: 'contract_qty'},
                {data: 'elc_date', name: 'elc_date'},
                {data: 'lc_contract_type', name: 'lc_contract_type'},
              {data: 'action', name: 'action', orderable: false, searchable: false}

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
                    .on('keyup', function () {
                        column.search($(this).val(), false, false, true).draw();
                    });

<<<<<<< HEAD
    $('#dataTables').DataTable({
    	order: [], //reset auto order
	    processing: true,
	    responsive: false,
	    serverSide: true,
        pagingType: "full_numbers",
        dom: "<'row'<'col-sm-2'l><'col-sm-4'i><'col-sm-3 text-center'B><'col-sm-3'f>>tp",
	    ajax: '{!! url("commercial/export/sales_contract/sales_contract_get_data") !!}',
	    columns: [
	        {data: 'serial_no', name: 'serial_no'},
	        {data: 'lc_contract_no',  name: 'lc_contract_no'},
	        {data: 'b_name', name: 'b_name'},
	        {data: 'hr_unit_name', name: 'hr_unit_name'},
	        {data: 'contract_no_by',  name: 'contract_no_by'},
	        {data: 'contract_qty', name: 'contract_qty'},
            {data: 'elc_date', name: 'elc_date'},
            {data: 'lc_contract_type', name: 'lc_contract_type'},
	        {data: 'action', name: 'action', orderable: false, searchable: false}

	    ],
        buttons: [
            // {
            // 	extend: 'copy',
            // 	className: 'btn-sm btn-info',
            //     exportOptions: {
            //         columns: ':visible'
            //     },
            //     header: false,
            //     footer: true
            // },
            // {
            // 	extend: 'csv',
            // 	className: 'btn-sm btn-success',
            //     exportOptions: {
            //         columns: ':visible'
            //     },
            //     header: false,
            //     footer: true
            // },
            {
            	extend: 'excel',
            	className: 'btn-sm btn-warning',
                exportOptions: {
                    columns: ':visible'
                },
                header: false,
                footer: true
            },
            {
            	extend: 'pdf',
            	className: 'btn-sm btn-primary',
                exportOptions: {
                    columns: ':visible'
                },
                header: false,
                footer: true
            },
            {
            	extend: 'print',
            	className: 'btn-sm btn-default',
                exportOptions: {
                    columns: ':visible'
                },
                header: false,
                footer: true
            }
        ],
        initComplete: function () {
            var api =  this.api();

            // Apply the search
            api.columns(searchable).every(function () {
                var column = this;
                var input = document.createElement("input");
                input.setAttribute('placeholder', $(column.header()).text());

                $(input).appendTo($(column.header()).empty())
                .on('keyup', function () {
                    column.search($(this).val(), false, false, true).draw();
                });

                $('input', this.column(column).header()).on('click', function(e) {
                    e.stopPropagation();
                });
            });

            // each column select list
            api.columns(selectable).every( function (i, x) {
                var column = this;

                var select = $('<select><option value="">'+$(column.header()).text()+'</option></select>')
                    .appendTo($(column.header()).empty())
                    .on('change', function(e){
                        var val = $.fn.dataTable.util.escapeRegex(
                            $(this).val()
                        );
                        column.search(val ? val : '', true, false ).draw();
=======
                    $('input', this.column(column).header()).on('click', function(e) {
>>>>>>> d5f6b840decf86875a90588bc017f95278527100
                        e.stopPropagation();
                    });
                });
             }
       }); 

}); 

</script>
@endpush
@endsection


