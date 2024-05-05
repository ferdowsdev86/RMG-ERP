@extends('pms.backend.layouts.master-layout')
@section('title', 'Stock List')

@push('css')
  <style>
    .dataTables_wrapper .dt-buttons {
        padding-left: 28% !important;
        text-align: center;
    }
    a[href]:after { content: none !important; }
    thead {display: table-header-group;}
    th{
        font-size: 12px;
        font-weight: bold;
    }
    
    #example th:nth-child(1) input{
      width: 70px !important;
    }
    #example th:nth-child(2) input{
      width: 70px !important;
    }
    #example th:nth-child(4) input{
      width: 70px !important;
    }
    #example th:nth-child(5) input{
      width: 100px !important;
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
                  <a href="#">PMS</a>
              </li>
              <li>
                  <a href="#">Inventory</a>
              </li>
              <li class="active">Stock</li>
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
                                    <th width="5%" >Unit</th>
                                    <th width="5%">Warehouse</th>
                                    <th width="8%">Category</th>
                                    <th width="18%">Item</th>
                                    <th width="50%">Attributes</th>
                                    <th width="12%">Quantity</th>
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
// data table
var dt;
$(document).ready(function(){ 
    var searchable = [1,2,3,4,];
    var selectable = [];
    var exportColName = ['Sl','Unit', 'Warehouse','Category', 'Item', 'Attributes', 'Stock Qty'];
    var dropdownList = {
      
    };

    var exportCol = [0,1,2,3,4,5,6];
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
           url: '{!! url("pms/inventory-stock-data") !!}',
           type: "GET",
           headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
           } 
        }, 
        dom: "lBftrip",
        buttons: [   
          {
              extend: 'csv', 
              className: 'btn btn-sm btn-success',
              title: 'Stock list',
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
              title: 'Stock list',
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
              title: 'Stock list',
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
              messageTop: customReportHeader('Stock list', { })
          } 
        ],
        columns: [  
            { data: 'DT_RowIndex', name: 'DT_RowIndex' },
            { data: 'hr_unit_name', name: 'hr_unit_name' },
            { data: 'warehouse_name',  name: 'warehouse_name'},
            { data: 'category_name',  name: 'category_name'},
            { data: 'name',  name: 'name'},
            { data: 'attributes',  name: 'attributes'},
            { data: 'qty',  name: 'qty'},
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
                .on('keyup', function (e) {
                    if(e.keyCode == 13){
                        column.search($(this).val(), false, false, true).draw();
                    }
                    // column.search($(this).val(), false, false, true).draw();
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
      $('tr td:nth-child(16) .dropdown-menu').each(function (){
        $(this).addClass('dropdown-inline-flex')
      })
    }else{
      $('tr td:nth-child(16) .dropdown-menu').each(function (){
        $(this).removeClass('dropdown-inline-flex')
      })
    }
  });
}); 
</script>
@endpush