@extends('commercial.index')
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
                <li class="active"> Freight Charge List </li>
            </ul><!-- /.breadcrumb -->
        </div>

        <div class="page-content">
            <div class="page-header">
              <h1>Export L/C <small><i class="ace-icon fa fa-angle-double-right"></i>Freight Charge List </small></h1>
            </div>
          <!---Form 1---------------------->
          @include('inc/message')
            <div class="row">

                <div class="col-sm-12">
                  <div class="table-responsive">
                    <table id="dataTables" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>File No</th>
                                <th>Freight Master ID</th>
                                <th>Invoice No</th>
                                <th>Type</th>
                                <th>Rate</th>
                                <th>Freight TK</th>
                                <th>Recive Pcs</th>
                                <th>Recive Pcs USD</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                          <?php foreach ($freightCharges as $freightCharge) { ?>
                            <tr>
                              <th>{{ $freightCharge->file_no }}</th>
                              <th>{{ $freightCharge->freight_master_id }}</th>
                              <th>{{ $freightCharge->invoice_no }}</th>
                              <th>{{ $freightCharge->type }}</th>
                              <th>{{ $freightCharge->rate }}</th>
                              <th>{{ $freightCharge->freight_tk }}</th>
                              <th>{{ $freightCharge->freight_rcv_pcs }}</th>
                              <th>{{ $freightCharge->freight_rcv_usd }}</th>
                              <th>
                                <a href="{{url('commercial/export/freight_charge_delete/'.$freightCharge->id)}}" class="btn btn-xs btn-danger" title="Delete" onclick="return confirm('Are you sure?')"><i class="fa fa-trash"></i></a>
                              </th>
                            </tr>
                          <?php } ?>
                        </tbody>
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
    var searchable = [2];
    var oTable = $('#dataTables').DataTable({
      searching: true,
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
        }
    });

    var invoice = '@isset($_GET["invoice"]){{ $_GET["invoice"]}} @endisset';
    if(invoice){
        $('div.dataTables_filter input').val(invoice);
        $('div.dataTables_filter input').trigger('keyup');
    }

});
</script>
@endsection
