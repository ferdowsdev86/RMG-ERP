@extends('commercial.index')
@push('css')
<style type="text/css">
  .sub-table-recon tr:first-child td, .sub-table-recon{border-top: none !important; }
  .dt-buttons{display: none;}
  .dataTables_filter input{ width: 100px !important; }
  .dataTables_info{padding-left: 50px; padding-top: 2px !important;}
  
</style>
@endpush
@section('content')
<div class="main-content">
       <div class="main-content-inner">
           <div class="breadcrumbs ace-save-state" id="breadcrumbs">
               <ul class="breadcrumb">
                   <li>
                       <a href="#">Commercial</a>
                   </li>
                   <li class="active">File Profile Information</li>
               </ul><!-- /.breadcrumb -->
           </div>
 
           <div class="page-content">
               <div class="page-header">
                   <h1 style="float:left;">Commercial<small> <i class="ace-icon fa fa-angle-double-right"></i> File Profile Information</small></h1>

                   {{-- <a type="button" href="" class="btn btn-xs btn-danger"><span class="fa fa-file-pdf-o" aria-hidden="true"></span> Download</a> --}}
                   <button class="btn btn-xs btn-primary hidden-print" onclick=""><span class="glyphicon glyphicon-print" aria-hidden="true"></span> Print</button>
               </div>
 
               <div class="row">
                   <div class="col-xs-12">
                       <div id="user-profile-1" class="user-profile row">
                           <div class="col-sm-3 center">
                               <div id="pro_pic">
                                {{-- <span class="profile-picture">
                                   
                                    <a href="{{ asset(!empty($order->stl_img_link)?$order->stl_img_link:'assets/images/avatars/profile-pic.jpg') }}" target="_blank">
                                      <img id="avatar" style="width: 180px; height: 200px;" class="img-responsive" alt="profile picture" src="{{ asset(!empty($order->stl_img_link)?$order->stl_img_link:'assets/images/avatars/profile-pic.jpg') }}"/>
                                    </a>
                                </span> --}}
                                   <div class="space-4"></div>
                                   <div class="width-80 label label-info label-xlg arrowed-in arrowed-in-right">
 
                                       <div class="inline position-relative">
                                           <a href="#" class="user-title-label">
                                               <span class="white"></span>
                                           </a>
                                       </div>
                                   </div>
                               </div>
 
                               <div class="space-6"></div>
                               <div class="profile-contact-info" id="contactInfo">
                                   <div class="profile-contact-links align-left">
                                       <p><h4 style="text-align: center;">File No. : {{$file->file_no}}</h4> </p>
                                       <p style="text-align: center;">Created At : {{$file->created_at}}</p>
                                   </div>
                               </div>
 
                           </div>
 
                           <div class="col-sm-9">
                               <div id="accordion" class="accordion-style1 panel-group accordion-style2">
                                   <!-- Sales Contract Information -->
                                   <div class="panel panel-info">
                                       <div class="panel-heading">
                                           <h4 class="panel-title">
                                               <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#sales_contract_info" aria-expanded="true">
                                                   <i class="bigger-110 ace-icon glyphicon glyphicon-minus-sign" data-icon-hide="ace-icon glyphicon glyphicon-minus-sign" data-icon-show="ace-icon glyphicon glyphicon-plus-sign"></i>
                                                   Sales Contract Information
                                               </a>
                                           </h4>
                                       </div>
 
                                       <div class="panel-collapse collapse in" id="sales_contract_info" aria-expanded="true" style="">
                                           
                                           <div class="panel-body">
                                            <p><h5>Current Sales Contract: {{$sales_contract->lc_contract_no}} &nbsp</h5>
                                               <a href="{{url('commercial/export/sales_contract/sales_contract_view/'.$sc_id)}}" class="btn btn-xs btn-primary" data-toggle="tooltip" title="Edit Sales Contract" target="_blank">
                                              View Information
                                              </a>
                                            </p>
                                           </div>
                                           

                                           <div class="widget-body" id="sales_contract_info_Table">
                                             <div class="row">
                                                 
                                             </div>
                                           </div>
                                       </div>
                                   </div>
 
                                  
                                   <!-- BTB Information -->
                                   <div class="panel panel-default">
                                       <div class="panel-heading">
                                           <h4 class="panel-title">
                                               <a class="accordion-toggle collapsed" data-toggle="collapse" data-parent="#accordion" href="#btb_info">
                                                   <i class="ace-icon glyphicon glyphicon-plus-sign bigger-110" data-icon-hide="ace-icon glyphicon glyphicon-minus-sign" data-icon-show="ace-icon glyphicon glyphicon-plus-sign"></i>
                                                   BTB Information
                                               </a>
                                           </h4>
                                       </div>
 
                                       <div class="panel-collapse collapse" id="btb_info">
                                           
                                           <div class="panel-body">
                                              <div class="row">
                                                  <div class="col-xs-12 table-responsive">  
                                                      <table id="dataTables" class="table table-striped table-bordered" style="width: 100%;">
                                                          <thead>
                                                              <tr>
                                                                  <th>Sl.</th>
                                                                  <th>Supplier</th>
                                                                  <th>L/C No</th>
                                                                  <th>L/C Status</th>
                                                                  <th>L/C Date</th>
                                                                  <th>L/C Type</th>
                                                                  <th>Status</th>
                                                              </tr>
                                                          </thead>
                                                      </table>
                                                  </div>
                                              </div>
                                           </div>
                                              

                                           <div class="widget-body" id="btb_info_table">
                                             
                                           </div>
 

                                       </div>
                                   </div>
 
                                   <!-- PI Information -->
                                   <div class="panel panel-default">
                                       <div class="panel-heading">
                                           <h4 class="panel-title">
                                               <a class="accordion-toggle collapsed" data-toggle="collapse" data-parent="#accordion" href="#pi_info">
                                                   <i class="ace-icon glyphicon glyphicon-plus-sign bigger-110" data-icon-hide="ace-icon glyphicon glyphicon-minus-sign" data-icon-show="ace-icon glyphicon glyphicon-plus-sign"></i>
                                                   PI Information
                                               </a>
                                           </h4>
                                       </div>
 
                                       <div class="panel-collapse collapse" id="pi_info">
                                           
                                           <div class="panel-body">
                                               <div class="row">
                                                  <div class="col-xs-12 table-responsive">  
                                                      <table class="table table-striped table-bordered" style="width: 100%;">
                                                          <thead>
                                                              <tr>
                                                                  <th>PI No</th>
                                                                  <th>Category</th>
                                                                  <th>Total PI Value</th>
                                                              </tr>
                                                          </thead>
                                                          @if(isset($pi_info))
                                                            @foreach($pi_info as $pi)
                                                            <tbody>
                                                                <td>{{$pi->pi_no}}</td>
                                                                <td>{{$pi->pi_category}}</td>
                                                                <td>{{$pi->total_pi_value}}</td>
                                                            </tbody>
                                                            @endforeach
                                                          @else
                                                            <tbody>
                                                              <td colspan="3">No Data Available</td>
                                                            </tbody>
                                                          @endif
                                                      </table>
                                                  </div>
                                              </div>
                                           </div>
                                               

                                           <div class="widget-body" id="pi_info_table">
                                             <div class="row">
                                                 <div class="col-sm-12">
                                                   
                                                 </div>
                                             </div>
                                           </div>

                                       </div>
                                   </div>

                                   <!-- Order Information -->
                                   <div class="panel panel-default">
                                       <div class="panel-heading">
                                           <h4 class="panel-title">
                                               <a class="accordion-toggle collapsed" data-toggle="collapse" data-parent="#accordion" href="#order_info">
                                                   <i class="ace-icon glyphicon glyphicon-plus-sign bigger-110" data-icon-hide="ace-icon glyphicon glyphicon-minus-sign" data-icon-show="ace-icon glyphicon glyphicon-plus-sign"></i>
                                                   Order Information
                                               </a>
                                           </h4>
                                       </div>
 
                                       <div class="panel-collapse collapse" id="order_info">
                                           
                                           <div class="panel-body">
                                               <div class="row">
                                                  <div class="col-xs-12 table-responsive">  
                                                      <table class="table table-striped table-bordered" style="width: 100%;">
                                                          <thead>
                                                            <tr>
                                                              <th width="20%">Amendment Number</th>
                                                              <th width="20%">Order Number</th>
                                                              <th width="20%">Qty</th>
                                                              <th width="20%">Agent FOB</th>
                                                              <th width="20%">Value</th>
                                                            <tr>
                                                          </thead>
                                                          @if(isset($sales_order))
                                                            <tbody>
                                                              <?php $sum_qty=0; $sum_value=0;?>
                                                              @foreach($sales_order as $value)
                                                                   <?php 
                                                                   $cvalue=$value->order_qty*$value->agent_fob;
                                                                   $sum_qty += $value->order_qty;
                                                                   $sum_value += $cvalue;
                                                                    ?>
                                                                  <tr>
                                                                   <td>{{$value->amend_no}}</td>
                                                                   <td>{{$value->order_code}}</td>
                                                                   <td>{{$value->order_qty}}</td>
                                                                   <td>{{$value->agent_fob}}</td>
                                                                   <td>{{$cvalue}}</td>
                                                                </tr>
                                                              @endforeach

                                                            </tbody>
                                                            <tfoot>
                                                              <th width="20%" align="right"><b>Total :</b></th>
                                                              <th colspan="3" >
                                                                {{$sum_qty}}
                                                              </th>

                                                              <th width="20%">
                                                                {{$sum_value}}
                                                              </th>
                                                            </tfoot>
                                                          @else
                                                            <tbody>
                                                              <td colspan="5">No Data Found</td>
                                                            </tbody>
                                                          @endif

                                                      </table>
                                                  </div>
                                              </div>
                                           </div>
                                               

                                           <div class="widget-body" id="pi_info_table">
                                             <div class="row">
                                                 <div class="col-sm-12">
                                                   
                                                 </div>
                                             </div>
                                           </div>

                                       </div>
                                   </div>

                               </div>
                           </div>
                       </div>
                   </div>
               </div>
           </div>
       </div>
   </div>
 
<script type="text/javascript">
$(document).ready(function(){

    var searchable = [1,3,5];
    var selectable = [2,4,6,7];


    $('#dataTables').DataTable({
        order: [], //reset auto order
        processing: true,
        responsive: false,
        serverSide: true,
        pagingType: "full_numbers",
        
        ajax: {
            url: '{!! url("commercial/export/file_profile/btb_data") !!}',
            data: function (d) {
                    d.file  = '{{$file->id}}'
                    
                    
                },
            type: "get",
            headers: {
                  'X-CSRF-TOKEN': '{{ csrf_token() }}'
            } 
        },
        dom: "<'row'<'col-sm-2'l><'col-sm-4'i><'col-sm-3 text-center'B><'col-sm-3'f>>tp", 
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
        columns: [ 
            { data: 'DT_RowIndex', name: 'DT_RowIndex' },  
            { data: 'sup_name',  name: 'sup_name' }, 
            { data: 'lc_no', name: 'lc_no' }, 
            { data: 'lc_status', name: 'lc_status' }, 
            { data: 'lc_date', name: 'lc_date' },
            { data: 'lc_type_name', name: 'lc_type_name' }, 
            { data: 'lc_active_status', name: 'lc_active_status' }
            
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

            //     var select = $('<select><option value="">'+$(column.header()).text()+'</option></select>')
            //         .appendTo($(column.header()).empty())
            //         .on('change', function(e){
            //             var val = $.fn.dataTable.util.escapeRegex(
            //                 $(this).val()
            //             );
            //             column.search(val ? val : '', true, false ).draw();
            //             e.stopPropagation();
            //         });

            //     $.each(dropdownList[i], function(j, v) {
            //         select.append('<option value="'+v+'">'+v+'</option>')
            //     }); 
            // });
        }   
    }); 
});
</script>

@endsection