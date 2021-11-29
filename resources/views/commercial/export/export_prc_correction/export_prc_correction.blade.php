@extends('commercial.layout')
@section('title', 'Export prc Correction')
@section('main-content')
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
                    <a href="#"> Commercial </a>
                </li>
                <li>
                    <a href="#"> Export </a>
                </li>
                <li>
                    <a href="#">Export PRC Correction List</a>
                </li>
                </ul><!-- /.breadcrumb -->
       
              </div>
              
              <div class="panel">

                <div class="panel-body">
                  <div class="style_section">

                    <div class="worker-list">
                        <table id="example" class="table table-striped table-bordered table-head" style="display: block;overflow-x: auto;width: 100%;" border="1">
                            <thead>
                                <tr>
                                    <th width="10%">SE. NO.</th>
                                    <th width="10%">File No.</th>
                                    <th width="10%">Invoice No.</th>
                                    <th width="10%">Value</th>
                                    <th width="10%">Reimbursement Value</th>
                                    <th width="10%">Transport Doc Shipped Date</th>
                                    <th width="10%" >Action</th>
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
{{-- <script type="text/javascript">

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

                    $('input', this.column(column).header()).on('click', function(e) {
                        e.stopPropagation();
                    });
                });
             }
       }); 

}); 

</script> --}}

<script type="text/javascript">
$(window).load(function() {
        //Data table
     var oTable = $('#dataTables_export_prc_correction').dataTable({
        "scrollY": true,
        "scrollX": true
        });
    var invoice = '@isset($_GET["invoice"]){{ $_GET["invoice"]}} @endisset';
    if(invoice){
        oTable.fnFilter(invoice);   
    }


    //Save
    $('body').on('click', '.saveButton', function(){
            var parent = $(this).parent().parent();
            // console.log(parent.html());
            var file_no_id      = parent.find('.f_id').val();
            console.log('File ID: ', file_no_id);
            var invoice_no      = parent.find('.invoice_no').text();
            var invoice_value   = parent.find('.invoice_value').text();
            var reimb_value     = parent.find('.reimb_value_input').val();

            console.log('Reim val: ', reimb_value);
            if(reimb_value==null || reimb_value=="" ){ alert("Please insert Reimbursement Value");}
            else{
                    $.ajax({
                                url: "{{url('commercial/export/export_prc_correction_save')}}",
                                type: 'GET',
                                dataType: 'json',
                                data: {file_no_id: file_no_id, invoice_no: invoice_no, invoice_value: invoice_value, reimb_value: reimb_value,
                                              _token: '{{csrf_token()}}' },

                            success: function(data){
                                // alert('Successfully Added');
                                alert(data);
                            },
                            error: function(data){
                                alert('Something is wrong!');
                            },

                    });
                 }

    });

    //Update
    $('body').on('click', '.editButton', function(){
            var parent = $(this).parent().parent();
            // console.log(parent2.html());
            var reimb_value     = parent.find('.reimb_value_input').val();
            var prc_id          = parent.find('.prc_id').val();
            console.log('Reim val: ', reimb_value);
            if(reimb_value==null || reimb_value=="" ){ alert("Please insert Reimbursement Value");}
            else{
                    $.ajax({
                                url: "{{url('commercial/export/export_prc_correction_update')}}",
                                type: 'GET',
                                dataType: 'json',
                                data: {prc_id: prc_id, reimb_value: reimb_value,  _token: '{{csrf_token()}}' },

                            success: function(data){
                                // alert('Successfully Added');
                                alert(data);
                            },
                            error: function(data){
                                alert('Something is wrong!');
                            },

                    });
                }
    });


});  //window-end

</script>
@endpush
@endsection


