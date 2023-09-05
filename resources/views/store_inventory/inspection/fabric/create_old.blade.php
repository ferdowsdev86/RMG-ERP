@extends('store_inventory.layout')
@section('title', 'Inspection List')

@push('css')
  <style>
    a[href]:after { content: none !important; }
    thead {display: table-header-group;}
    th{
        font-size: 12px;
        font-weight: bold;
        
    }
    
    #example th:nth-child(2) input{
      width: 95% !important;
    }
    #example th:nth-child(4) input{
      width: 95% !important;
    }
    #example th:nth-child(3) select{
      width: 55px !important;
    }
    #example th:nth-child(5) input{
      width: 70px !important;
    }
    
    #example th:nth-child(6) input{
      width: 55px !important;
    }
    #example th:nth-child(7) input{
      width: 150px !important;
    }
    #example th:nth-child(8) input{
      width: 50px !important;
    }
    #example th:nth-child(9) input{
      width: 60px !important;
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
@section('main-content')

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
          <ul class="breadcrumb">
              <li>
                  <i class="ace-icon fa fa-home home-icon"></i>
                  <a href="#">Store</a>
              </li>
              <li>
                  <a href="#">Inspection</a>
              </li>
              <li class="active">Inspection List</li>
              <li class="top-nav-btn">
                
              </li>
          </ul><!-- /.breadcrumb -->

      </div>

        <div class="page-content">
            <div class="">
                <div class="panel panel-info">
                    <div class="panel-body">
                        <table id="example" class="table table-striped table-bordered" style="display: block;overflow-x: auto;width: 100%;" border="1">
                            <thead>
                              <tr class="success">
                                <th width="2%">SL.</th>
                                <th width="8%">PI No</th>
                                <th width="8%">Challan No</th>
                                <th width="15%">Invoice No</th>
                                <th width="10%">Supplier</th>
                                <th width="8%">Buyer</th>
                                <th width="13%">Style No</th>
                                <th width="10%">Roll Qty</th>
                                <th width="10%">Inspection Roll Qty</th>
                                <th width="2%">Action</th>
                              </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>

@endsection

@push('js')

<script type="text/javascript">

var dt;
$(document).ready(function(){ 
    var searchable = [1,2,3,4,5,6];
    var selectable = [];
    var exportColName = ['Sl', 'PI No', 'Challan No','Invoice No', 'Supplier', 'Buyer', 'Style No', 'Roll Qty', 'Inspection Roll Qty'];
    var dropdownList = {};

    var exportCol = [0,1,2,3,4,5,6,7,8];
    dt = $('#example').DataTable({
        order: [], //reset auto order
        lengthMenu: [[15, 25, 50, 100, -1], [15, 25, 50, 100, "All"]],
        processing: true,
        language: {
          processing: '<i class="fa fa-spinner fa-spin orange bigger-500" style="font-size:60px;margin-top:50px;z-index:100;"></i>'
        },
        responsive: true,
        serverSide: true,
        pagingType: "full_numbers", 
        ajax: {
           url: '{!! url("store_inventory/inspection/fabric-inspection-list") !!}',
           type: "GET" 
        }, 
        dom: "lBftrip",
        buttons: [   
          {
              extend: 'csv', 
              className: 'btn btn-sm btn-success',
              title: 'Order list',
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
              extend: 'excel', 
              className: 'btn btn-sm btn-warning',
              title: 'Order list',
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
              title: 'Order list',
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
              messageTop: customReportHeader('Order list', { })
          } 
        ],
        columns: [  
            { data: 'DT_RowIndex', name: 'DT_RowIndex' },
            { data: 'pi_no', name: 'pi_no' },
            { data: 'challan_no', name: 'challan_no' },
            { data: 'inv_no',  name: 'inv_no' },
            { data: 'sup_name', name: 'sup_name' },
            { data: 'b_name', name: 'b_name' },
            { data: 'stl_no', name: 'stl_no' },
            { data: 'total_receive_qty', name: 'total_receive_qty' },
            { data: 'package_qty', name: 'package_qty' },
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
                .on('keyup', function () {
                    column.search($(this).val(), false, false, true).draw();
                });

                $('input', this.column(column).header()).on('click', function(e) {
                    e.stopPropagation();
                });
            });
            api.columns(selectable).every( function (i, x) {
                var column = this;

                var select = $('<select style="width: 140px; height:25px; border:1px solid whitesmoke; font-size: 12px; font-weight:bold;"><option value="">'+$(column.header()).text()+'</option></select>')
                    .appendTo($(column.header()).empty())
                    .on('change', function(e){
                        var val = $.fn.dataTable.util.escapeRegex(
                            $(this).val()
                        );
                        
                        column.search(val ? '^'+val+'$' : '', true, false ).draw();
                        column.search(val ? val.toUpperCase().replace("'S","").replace( /&/g, '&amp;' ): '', true, false ).draw();
                        e.stopPropagation();
                    });

                $.each(dropdownList[i], function(j, v) {
                    select.append('<option value="'+v+'">'+v+'</option>')
                });
            // }, 1000);
            });
        }
   });
  
  dt.on( 'draw', function () {
    var totalRaw = dt.rows().count();
    if(totalRaw < 3){
      $('tr td:nth-child(14) .dropdown-menu').each(function (){
        $(this).addClass('dropdown-inline-flex')
      })
    }else{
      $('tr td:nth-child(14) .dropdown-menu').each(function (){
        $(this).removeClass('dropdown-inline-flex')
      })
    }
  });
});
</script>
@endpush