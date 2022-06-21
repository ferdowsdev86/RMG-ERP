@extends('commercial.layout')
@section('title', 'PI Forwarding Create List')
@section('main-content')
@push('css')
    <style>
        #example tr th:nth-child(2) input{
            width: 40px !important;
        }

        #example tr th:nth-child(5) input{
            width: 40px !important;
        }


        #example tr th:nth-child(4) input{
            width: 60px !important;
        }


        #example tr th:nth-child(6) input{
            width: 40px !important;
        }
        
        #example tr th:nth-child(7) input{
            width: 40px !important;
        }

        #example tr th:nth-child(8) input{
            width: 40px !important;
        }

        #example tr th:nth-child(9) input{
            width: 40px !important;
        }


       #example tr th:nth-child(10) input{
            width: 40px !important;
        }

        #example tr th:nth-child(12) input{
            width: 40px !important;
        }

    </style>
@endpush
<div class="main-content">
    <div class="main-content-inner">

        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Commercial </a>
                </li>
                <li>
                    <a href="#"> Import </a>
                </li>
                <li class="active"> PI Forwarding List</li>
            </ul><!-- /.breadcrumb -->
        </div>


        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <div class="panel">
                <div class="panel-body">
                    <div class="style_section">
                        <div class="worker-list">
                            <table id="example" class="table table-striped table-bordered table-head table-responsive" style="overflow-x: auto;width: 100%;" border="1">
                                <thead>
                                    <tr>
                 
                                        <th width="05%">Sl.</th>
                                        <th width="05%">Unit </th>
                                        <th width="30%">Supplier</th>
                                        <th width="10%">Ref No.</th>
                                        <th width="10%">File</th>
                                        <th width="5%">lc Amount</th>
                                        <th width="5%">Currency</th>
                                        <th width="10%">lc Type</th>
                                        <th width="5%">Buyer</th>
                                        <th width="5%">Pay Type</th>
                                        <th width="5%">Period</th>
                                        <th width="5%">lc Status</th>
                                        <th width="5%">PI No</th>
                                     
                                
                                    
                                        {{-- <th width="10%">Action</th> --}}
                                    </tr> 
                                </thead>     
                            </table>
                        </div><!-- /.col -->
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>


@push('js')

<script type="text/javascript">

$(document).ready(function(){ 
    // var selectable = [5];

var exportColName = ['SL','hr_unit_short_name','sup_name','ref_no', 'file_number', 'lc_amount','currency','lc_type_name','payment_type_name','period_days','lc_status'];
    var searchable = [1,2,3,4,5,6,7,8,9,11,12];
                    // var selectable = [2,4,7];
                    {{-- var dropdownList = { 
                        '2' :[@foreach($supplierList as $e) <?php echo "\"$e\"," ?> @endforeach],
                        '4' :['Foreign', 'Local'],
                         '6' :[@foreach($typeList as $e) <?php echo "\"$e\"," ?> @endforeach], 
                        '7' :['Active','Cancel']
                    };
                --}}
    var exportCol = [0,1,2,3,4,5,6,7,8,9];

    var dt = $('#example').DataTable({
        responsive: true,
          order: [], //reset auto order
          lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
          processing: true,
          language: {
              processing: '<i class="fa fa-spinner fa-spin orange bigger-500" style="font-size:60px;margin-top:50px;z-index:100;"></i>'
          },
          responsive: true,
          serverSide: true,
          pagingType: "full_numbers", 
          ajax: {
               url: '{!! url("commercial/import/pi/pi-forwarding-getlistdata") !!}',
               type: "get",
              // data:  {
              //       unit  = $('#unit').val(),
              //       emp_type = $('#emp_type').val(),
              //       as_status = $('#as_status').val(),
              //       otnonot = $('#otnonot').val(),
              //       doj_from = $('#doj_from').val(),
              //       doj_to = $('#doj_to').val()
              //   },

               headers: {
                     'X-CSRF-TOKEN': '{{ csrf_token() }}'
               } 
          }, 
          dom: "lBftrip",
          buttons: [   
                 {
                  extend: 'csv', 
                  className: 'btn btn-sm btn-success',
                  title: 'PI list',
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
                  title: 'PI list',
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
            { data: 'DT_RowIndex', name: 'DT_RowIndex' }, 
            { data: 'hr_unit_short_name', name: 'hr_unit_short_name' },
            { data: 'sup_name',  name: 'sup_name' },
            { data: 'ref_no', name: 'ref_no'},
            { data: 'file_number', name: 'file_number' }, 
            { data: 'lc_amount', name: 'lc_amount' }, 
            { data: 'currency', name: 'currency' }, 
            { data: 'lc_type_name', name: 'lc_type_name' },
            { data: 'buyer_name', name: 'buyer_name' }, 
            { data: 'payment_type_name', name: 'payment_type_name'},
            { data: 'period_days', name: 'period_days' },
            { data: 'lc_status', name: 'lc_status' },
            { data: 'pi_no', name: 'pi_no' }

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
