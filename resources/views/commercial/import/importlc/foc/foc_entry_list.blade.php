@extends('commercial.layout')
@section('title', 'Foc List')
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
                    <a href="#"> Import </a>
                </li>
                <li class="#"> FOC Entry & Update</li>
                <li class="active">FOC List   </li>
                </ul><!-- /.breadcrumb -->
       
              </div>
              
              <div class="panel">

                <div class="panel-body">
                  <div class="style_section">

                    <div class="worker-list">
                        <table id="dataTables_foc_list" class="table table-striped table-bordered" style="width:100%;">
                        <thead>
                            <tr>
                                <th>SE. NO.</th>
                                <th>File No</th>
                                <th>Mode</th>
                                <th>Item</th>
                                <th>Invoice No.</th>
                                <th>Transport Doc No-1</th>
                                <th>Transport Doc No-2</th>
                                <th>Transport Doc Date</th>
                                <th>Supplier</th>
                                <th>value</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody >
                            @foreach ($datas as $data)
                            <tr>
                                <td>{{$loop->index+1}}</td>
                                <td>{{$data->file_no}}</td>
                                <td>{{$data->foc_mode}}</td>
                                <td>{{$data->item_name}}</td>
                                <td>{{$data->foc_invoice_no}}</td>
                                <td>{{$data->trans_doc_no1}}</td>
                                <td>{{$data->trans_doc_no2}}</td>
                                <td>{{$data->trans_doc_date}}</td>
                                <td>{{$data->supplier_name}}</td>
                                <td>{{$data->foc_value}}</td>
                                <td>
                                    <a href="{{url('/')}}/comm/import/importlc/focedit/{{$data->id}}" class="btn btn-primary btn-xs" role="button" title="edit">
                                        <i class="fa fa-edit fa-sm"></i>
                                    </a>
                                    <a href="{{url('/')}}/comm/import/importlc/focdelete/{{$data->id}}" class="btn btn-danger btn-xs" role="button" data-toggle="tooltip" title="delete" onclick="return confirm('Are you sure you want to delete?');">
                                        <i class="fa fa-trash fa-sm"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        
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

     $(document).ready(function() {
        //Showing data table
         $('#dataTables_foc_list').DataTable({
            "scrollY": true,
            "scrollX": true
            });
        
    });

</script>
@endpush
@endsection


