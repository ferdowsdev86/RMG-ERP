@extends('commercial.layout')
@section('title', 'Export Data Entry List')
@section('main-content')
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
                <li class="active">Export Data Entry-1A List</li>
            </ul><!-- /.breadcrumb -->
        </div>

        <div class="page-content"> 
            <div class="page-header">
                <h1>Commercial <small><i class="ace-icon fa fa-angle-double-right"></i>  Export <i class="ace-icon fa fa-angle-double-right"></i> Export Data Entry-1A List  </small></h1>
            </div>
            @include('inc/message')
            <div class="row">
                 
                <div class="col-sm-12">
                  <div class="table-responsive"> 
                    <table id="dataTables" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Unit</th>
                                <th>File No</th>
                                <th>Invoice No</th>
                                <th>Invoice Date</th>
                                <th>ELC No</th>
                                {{-- <th>ELC Date</th> --}}
                                <th>Buyer</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tfoot class="bg-primary">
                            <tr>
                                <th>Unit</th>
                                <th>File No</th>
                                <th>Invoice No</th>
                                <th>Invoice Date</th>
                                <th>ELC No</th>
                                {{-- <th>ELC Date</th> --}}
                                <th>Buyer</th>
                                <th>Action</th>
                            </tr>
                        </tfoot>
                        
                    </table>
                  </div><!--- /. Row ---->
                </div>
            </div><!--- /. Row ---->


        </div>    {{-- Page-content end --}}
    </div>    {{-- main-content-inner end --}} 
</div>     {{-- main-content-end --}}
<script type="text/javascript">
 $(document).ready(function(){
    ///Filter

    var searchable = [2,3,4];
    var selectable = [0,1,5]; //use 4,5,6,7,8,9,10,11,....and * for all
    // dropdownList = {column_number: {'key':value}};
    var dropdownList = {
      '0' :[@foreach($unit as $e) <?php echo "\"$e\"," ?> @endforeach],
      '1' :[@foreach($file as $e) <?php echo "\"$e\"," ?> @endforeach],
      '5' :[@foreach($buyer as $e) <?php echo "\"$e\"," ?> @endforeach]
    };

    ////

    $('#dataTables').DataTable({
        order: [], //reset auto order
        processing: true,
        responsive: false,
        serverSide: true,
        pagingType: "full_numbers",
        dom: "<'row'<'col-sm-2'l><'col-sm-3'i><'col-sm-4 text-center'B><'col-sm-3'f>>tp", 
        buttons: [  
            {
                extend: 'copy', 
                className: 'btn-sm btn-info',
                exportOptions: {
                    columns: ':visible'
                }
            }, 
            {
                extend: 'csv', 
                className: 'btn-sm btn-success',
                exportOptions: {
                    columns: ':visible'
                }
            }, 
            {
                extend: 'excel', 
                className: 'btn-sm btn-warning',
                exportOptions: {
                    columns: ':visible'
                }
            }, 
            {
                extend: 'pdf', 
                className: 'btn-sm btn-primary', 
                exportOptions: {
                    columns: ':visible'
                }
            }, 
            {
                extend: 'print', 
                className: 'btn-sm btn-default',
                exportOptions: {
                    columns: ':visible'
                } 
            } 
        ], 
        ajax: '{!! url("commercial/export/exportdata_ajax") !!}',
        columns: [ 
         
          { data: 'hr_unit_name'},
          { data: 'file_no'},
          { data: 'inv_no'},
          { data: 'inv_date'},
          { data: 'lc_contract_no'},
          // { data: 'elc_date'},
          { data: 'b_name'},
          { data: 'action'}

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
                        e.stopPropagation();
                    });

           
                $.each(dropdownList[i], function(j, v) {
                    select.append('<option value="'+v+'">'+v+'</option>')
                }); 
            });
        }   
    }); 
});
    
</script>
@endsection