@extends('commercial.layout')
@section('title', 'Bill Of Entry List')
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
					<a href="#">Commercial</a>
					</li>  
					<li>
					<a href="#"> Import </a>
					</li>
					<li class="active">Bill of Entry List</li>
                </ul><!-- /.breadcrumb -->
       
              </div>
              
              <div class="panel">

                <div class="panel-body">
                  <div class="style_section">

                    <div class="worker-list">
                        <table id="example" class="table table-striped table-bordered table-head" style="overflow-x: auto;width: 100%;" border="1">
                            <thead>
                                <tr>
									<th>ID</th>
									<th>IMP Data Id</th>
									<th>Entry No</th>
									<th>Bond No</th>
									<th>Entry rec date</th>
									<th>Bank sub date</th>
									<th>Entry Date</th>
									<th>Copy Recive Date</th>
									<th>Duty Amount Taka</th>
									<th>Assement Value</th>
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
<script type="text/javascript">

$(document).ready(function(){ 
    // var selectable = [5];
    var exportColName = ['ID','IMP Data Id','Entry No', 'Bond No', 'Entry rec date','Bank sub date','Entry Date', 'Copy Recive Date','Duty Amount Taka','Assement Value'];
    var searchable = [1,4,5,6];
    var selectable = [2,3,7];

    var dropdownList = {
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
               url: '{!! url("commercial/import/billofentry_listData") !!}',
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
                {data: 'DT_RowIndex', name: 'DT_RowIndex'}, 
                {data: 'b_id', name: 'b_id'}, 
                {data: 'entry_no', name: 'entry_no'}, 
                {data: 'bond_no', name: 'bond_no'}, 
                {data: 'entry_recv_date', name: 'entry_recv_date'},
                {data: 'contro_bank_sub_date', name: 'contro_bank_sub_date'},
                {data: 'entry_date', name: 'entry_date'},
                {data: 'copy_rcv_date', name: 'copy_rcv_date'},
                {data: 'duty_amount_tk', name: 'duty_amount_tk'},
                {data: 'assesment_value', name: 'assesment_value'}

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


