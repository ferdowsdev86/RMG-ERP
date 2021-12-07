@extends('commercial.index')
@push('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
@endpush
@section('content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Commercial </a>
                </li>
                <li>
                    <a href="#">Export L/C </a>
                </li>
                <li class="active"> Export L/C Entry Update  List </li>
            </ul><!-- /.breadcrumb -->
        </div>

        <div class="page-content">
            <div class="page-header">
              <h1>Export L/C <small><i class="ace-icon fa fa-angle-double-right"></i>Export L/C Entry Update List</small></h1>
            </div>
          <!---Form 1---------------------->
          @include('inc/message')
            <div class="row">

                <div class="col-sm-12">
                  <div class="table-responsive">
                    <table id="dataTables" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Invoice No</th>
                                <th>Agent Invoice No</th>
                                <th>Ship Bill No</th>
                                <th>Vessel Birth</th>
                                <th>Transport Doc</th>
                                <th>Ship Bill No</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tfoot class="bg-primary">
                            <tr>
                              <th>Invoice No</th>
                              <th>Agent Invoice No</th>
                              <th>Ship Bill No</th>
                              <th>Vessel Birth</th>
                              <th>Transport Doc</th>
                              <th>Ship Bill No</th>
                              <th>Actions</th>
                            </tr>
                        </tfoot>

                    </table>
                  </div><!--- /. Row ---->
                </div>
            </div><!--- /. Row ---->

        </div><!-- /.page-content -->
    </div>
</div>
<script type="text/javascript">
$(document).ready(function(){
    ///Filter

    var searchable = [0,3,4,6];
    // var selectable = [1,2,5,7]; //use 4,5,6,7,8,9,10,11,....and * for all
    // dropdownList = {column_number: {'key':value}};
    // var dropdownList = {
    //   '1' :[@foreach($unit as $e) <?php echo "\"$e\"," ?> @endforeach],
    //   '2' :[@foreach($buyer as $e) <?php echo "\"$e\"," ?> @endforeach],
    //   '5' :[@foreach($bank as $e) <?php echo "\"$e\"," ?> @endforeach],
    //   '7' :['ELC', 'Contract']
    //
    // };

    ////
    // $.alert({
    //     title: 'Alert!',
    //     content: 'Please Select FIle Unit And Supplier Info!',
    // });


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
        ajax: '{!! url("commercial/export/export-lc-update-screen-data") !!}',

        columns: [

          { data: 'invoice_no', name: 'invoice_no' },
          { data:  'agent_inv_no', name:'agent_inv_no'},
          { data: 'ship_bill_no', name: 'ship_bill_no' },
          { data: 'vessel_berth', name: 'vessel_berth' },
          { data: 'transp_doc_no', name: 'transp_doc_no' },
          { data: 'ship_bill_no', name: 'ship_bill_no' },
          { data: 'action', name: 'action' }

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
            // api.columns(selectable).every( function (i, x) {
            //     var column = this;
            //
            //     var select = $('<select><option value="">'+$(column.header()).text()+'</option></select>')
            //         .appendTo($(column.header()).empty())
            //         .on('change', function(e){
            //             var val = $.fn.dataTable.util.escapeRegex(
            //                 $(this).val()
            //             );
            //             column.search(val ? val : '', true, false ).draw();
            //             e.stopPropagation();
            //         });
            //
            //
            //     $.each(dropdownList[i], function(j, v) {
            //         select.append('<option value="'+v+'">'+v+'</option>')
            //     });
            // });
        }
    });


  $('#dataTables tbody').on('click', 'button.delete', function () {

        var id = $(this).data('id');
        console.log(id);
        $.confirm({
            title: 'Are You Sure?',
            content: 'This Will Delete The Entry Parmanently.',
            buttons: {
                confirm: function () {
                    //$.alert('Confirmed!');
                    $.ajax({
                       url:"{{url('commercial/export/export-lc-entry-update2-delete')}}",
                       type: 'get',
                       data: { id: id},
                       success: function (response) {
                         if(response == 1){
                           $('#dataTables').DataTable().ajax.reload();
                         }else{
                           $.alert('<h5 style="color:#b74635;">Something Went Wrong Please Try Again!!</h5>');
                         }
                       }
                       });
                      },
                cancel: function () {
                    //$.alert('Canceled!');
                }

            }
        });
    });
  });
</script>
@push('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.js"></script>
@endpush
@endsection
