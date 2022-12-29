@extends('merch.layout')
@section('title', 'Quick Costing LIST')
@section('main-content')
@push('css')
  <style>
    a[href]:after { content: none !important; }
    thead {display: table-header-group;}
    th{
        font-size: 12px;
        font-weight: bold;
    }
    #example th:nth-child(2) input{
      width: 80px !important;
    }
    #example th:nth-child(3) select{
      width: 120px !important;
    }
    #example th:nth-child(4) select{
      width: 80px !important;
    }
    #example th:nth-child(5) input{
      width: 80px !important;
    }
    #example th:nth-child(6) input{
      width: 80px !important;
    }
    #example th:nth-child(7) input{
      width: 80px !important;
    }
    #example th:nth-child(8) input{
      width: 80px !important;
    }
    #example th:nth-child(11) input{
      width: 70px !important;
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

    .dropdown-toggle::after {
        display: none;
        content: "none";
    }

    .fa-pencil {
        color: #089bab;
    }
    .la-clipboard-list {
        color: #fda363;
    }
    .la-file-invoice-dollar {
        color: #0ed3fe;
    }

    .la-cog{
        font-weight:900 ;
        font-size: 20px !important;
    }
</style>
@endpush
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
          <ul class="breadcrumb">
              <li>
                  <i class="ace-icon fa fa-home home-icon"></i>
                  <a href="#">Merchandising</a>
              </li>
              <li>
                  <a href="#">Quick Costing</a>
              </li>
              <li class="active">Quick Costing List</li>
              @can('Create Quick Costing')
               <li class="top-nav-btn">
                <a class="btn btn-sm btn-primary text-white" href="{{ url('merch/quick-costing/create') }}"><i class="las la-plus"></i> Create Quick Costing</a>
              </li>
              @endcan
             
          </ul><!-- /.breadcrumb -->

      </div>

        <div class="page-content">
            <div class="">
                <div class="panel panel-info">
                    <div class="panel-body">
                        <table id="example" class="table table-striped table-bordered table-head" style="display: block;overflow-x: auto;width: 100%;" border="1">
                            <thead>
                                <tr class="success">
                                    <th width="5%">SL.</th>
                                    <th width="10%">Name</th>
                                    <th width="10%">Total Fob</th>
                                    <th width="10%">Total Confirm Fob</th>
                                    <th width="10%">Confirm Date</th>
                                    <th width="10%">Remarks</th>
                                    <th width="8%">Action</th>
                                </tr>
                            </thead>

                        </table>
                    </div>
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>

@push('js')

<script type="text/javascript">
$(document).ready(function(){
    var searchable = [1,2,3,4, 5];
    var exportColName = ['SL','Name','Total Fob','Total Confirm Fob', 'Confirm Date','Remarks'];
    var exportCol = [0,1,2,3,4,5];
    var dt = $('#example').DataTable({
        quickcosting: [], //reset auto quickcosting
        processing: true,
        language: {
          processing: '<i class="fa fa-spinner fa-spin orange bigger-500" style="font-size:60px;margin-top:50px;z-index:100;"></i>'
        },
        responsive: true,
        serverSide: true,
        pagingType: "full_numbers",
        ajax: {
           url: '{!! url("merch/quick-costing-list") !!}',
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
              title: 'Quick Costing list',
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
              title: 'Quick Costing list',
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
              title: 'Quick Costing list',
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
              messageTop: customReportHeader('Quick Costing list', { })
          }
        ],
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex' },
            { data: 'name', name: 'name' },
            { data: 'total_fob', name: 'total_fob' },
            { data: 'total_confirm_fob',  name: 'total_confirm_fob' },
            { data: 'confirm_date', name: 'confirm_date' },
            { data: 'remarks', name: 'remarks' },
            { data: 'action', name: 'action', quickcostingable: false, searchable: false }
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
