@extends('commercial.index')
@push('css')
	<style type="text/css">
		.divborder {
			border: 1px solid lightgray;
    		padding: 12px 0px;
		}
		.section_label {
		    background: aliceblue;
		}
	</style>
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
                    <a href="#"> Export </a>
                </li>
                <li class="active"> Export Fabric Consumption List </li>
            </ul><!-- /.breadcrumb -->
        </div>
        <div class="page-header">
            <h1>Export <small><i class="ace-icon fa fa-angle-double-right"></i> Export Fabric Consumption List </small></h1>
        </div>
        <div class="col-xs-12 table-responsive">
          <table class="table table-striped table-bordered" id="dataTable">
            <thead>
              <tr>
                <th>File No</th>
                <th>Unit</th>
								<th>Consumption</th>
								<th>Fabric Qty</th>
                <th>Invoice No</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($datas as $data)
              <tr>
                <td>{{$data->file_no}}</td>
                <td>{{$data->hr_unit_name}}</td>
								<td>{{$data->consumption}}</td>
								<td>{{$data->fabric_qty}}</td>
                <td>{{$data->invoice_no}}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>

      </div>

</div>
<!-- Display Erro/Success Message -->
<script type="text/javascript">
$(document).ready(function(){

  $('#dataTable').DataTable();
  var invoice = '@isset($_GET["invoice"]){{ $_GET["invoice"]}} @endisset';
  if(invoice){
    $('div.dataTables_filter input').val(invoice);
    $('div.dataTables_filter input').trigger('keyup');
  }

});

</script>
@endsection
