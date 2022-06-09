@extends('merch.layout')
@section('title', $page_title)

@push('css')
<style>
.dataTables_wrapper .dt-buttons{
  padding-left: 0% !important;
}
#styleTable td:nth-child(11),#orderTable td:nth-child(11)
{
    padding: 0 !important;
}
#orderTable td{padding: 2px !important;}
.avatar-130{
    height: 55% !important;
    width: auto !important;
    border-radius: 0 !important;
}
.user-profile{
    background: #fff;
    border-radius: 50%;
    width: 150px;
    height: 150px;
    margin: -85px auto;
    display: flex;
    justify-content: center;
    align-items: center;
    box-shadow: 0 1px 1px rgba(0,0,0,0.5);
}
</style>
@endpush

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <a href="/"><i class="ace-icon fa fa-home home-icon"></i>Marchendising</a>
                </li>
                <li>
                    <a href="#">Buyer Info</a>
                </li>
                <li>
                    <a href="#">Buyer</a>
                </li>
                <li class="active">Buyer Profile</li>
            </ul><!-- /.breadcrumb -->
        </div>

        <!-- Start :: Buyer Profile Section -->
        <div class="row">
            <div class="col-4">
                <div class="iq-card iq-card-block iq-card-stretch iq-card-height iq-user-profile-block"
                    style="height: calc(100% - 80px);">
                    <div class="iq-card-body">
                        <div class="user-details-block">
                            <div class="user-profile text-center"><img src="{{ $buyer->logo ? asset('assets/images/buyer/'.$buyer->logo) : asset('assets/images/buyer/default-logo.png') }}"
                                    class="avatar-130 img-fluid"></div>
                            <div class="text-center mt-3" style="margin-top: 95px !important;">
                                <h2><strong>{{ $buyer->b_name }}</strong></h2>
                                <p class="mb-0">{{ $buyer->b_address ? $buyer->b_address : '' }} {{ $buyer->b_country ? ', '.$buyer->b_country : '' }}</p>
                                <div class="buttons mt-3">
                                    <div class="btn-group"><a
                                            href="{{ url('merch/setup/buyer_profile_pdf',$buyer->b_id) }}"
                                            target="_blank" data-toggle="tooltip" data-placement="top" title=""
                                            data-original-title="Download {{ $buyer->b_name }} Profile"
                                            style="border-radius: 2px !important; padding: 4px;"><i
                                                class="fa fa-file-pdf-o bigger-120"></i> Get PDF</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                    <div class="iq-card-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="profile-user-info adv-info">
                                    <div class="profile-info-row">
                                        <div class="profile-info-name"> Local Agent </div>
                                        <div class="profile-info-value"><span> {{ $buyer->local_agent }} </span></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="profile-info-name">Contacts</div>
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <th>SL.</th>
                                            <th>Contact Person</th>
                                        </tr>
                                        @if (!$buyer->buyer_contacts->isEmpty())
                                          @foreach ($buyer->buyer_contacts as $key => $contact)
                                          <tr>
                                              <td>{{ $key + 1 }}</td>
                                              <td>{{ $contact->bcontact_person }}</td>
                                          </tr>
                                          @endforeach
                                        @else   
                                        <tr><td colspan="2" class="text-danger text-center">No Data Available</td></tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                    <div class="p-3">
                        <ul id="pills-tab" role="tablist" class="nav nav-pills mb-2 mt-2">
                            <li class="nav-item"><a data-toggle="tab" role="tab" aria-controls="home"
                                    aria-selected="true" href="#brands" class="nav-link active"><i
                                        class="green ace-icon fa fa-user bigger-120"></i>
                                    Brands
                                </a></li>
                            <li class="nav-item"><a data-toggle="tab" role="tab" aria-controls="home"
                                    aria-selected="true" href="#agents" class="nav-link"><i
                                        class="green ace-icon fa fa-user bigger-120"></i>
                                    Agents
                                </a></li>
                            <li class="nav-item"><a data-toggle="tab" role="tab" aria-controls="home"
                                    aria-selected="true" href="#seasons" class="nav-link"><i
                                        class="orange ace-icon fa fa-gift bigger-120"></i>
                                    Seasons
                                </a></li>
                            <li class="nav-item"><a data-toggle="tab" role="tab" aria-controls="home"
                                    aria-selected="true" href="#styles" class="nav-link"><i
                                        class="blue ace-icon fa fa-users bigger-120"></i>
                                    Styles
                                </a></li>
                            <li class="nav-item"><a data-toggle="tab" role="tab" aria-controls="home"
                                    aria-selected="true" href="#samples" class="nav-link"><i
                                        class="pink ace-icon fa fa-money bigger-120"></i>
                                    Samples
                                </a></li>
                            <li class="nav-item"><a data-toggle="tab" role="tab" aria-controls="home"
                                    aria-selected="true" href="#orders" class="nav-link"><i
                                        class="pink ace-icon fa fa-money bigger-120"></i>
                                    Orders
                                </a></li>

                        </ul>
                        <hr>
                        <div class="tabbable">
                            <div class="tab-content no-border">
                                <!-- Start :: Brands -->
                                <div id="brands" class="tab-pane in active">
                                  <table class="table dataTable table-bordered table-striped table-hover">
                                    <thead>
                                        <th>SL.</th>
                                        <th>Brand Name</th>
                                        <th>Brand Short Name</th>
                                        <th>Country</th>
                                    </thead>
                                    <tbody>
                                       
                                        @if (!$buyer->brands->isEmpty())
                                          @foreach ($buyer->brands as $key => $item)
                                          <tr>
                                              <td>{{ $key + 1 }}</td>
                                              <td>{{ $item->br_name }}</td>
                                              <td>{{ $item->br_shortname }}</td>
                                              <td>{{ $item->br_country }}</td>
                                          </tr>
                                          @endforeach
                                        @endif
                                    </tbody>
                                  </table>
                                </div>
                                <!-- End :: Brands -->

                                <!-- Start :: Agents -->
                                <div id="agents" class="tab-pane">
                                  <table class="table dataTable table-bordered table-striped table-hover">
                                    <thead>
                                        <th>SL.</th>
                                        <th>Name</th>
                                        <th>Address</th>
                                    </thead>
                                    <tbody>
                                        
                                        @if (!$buyer->agents->isEmpty())
                                          @foreach ($buyer->agents as $key => $item)
                                          <tr>
                                              <td>{{ $key + 1 }}</td>
                                              <td>{{ $item->agent_name }}</td>
                                              <td>{{ $item->agent_address }}</td>
                                          </tr>
                                          @endforeach
                                        @endif
                                    </tbody>
                                  </table>
                                </div>
                                <!-- End :: Agents -->

                                <!-- Start :: Seasons -->
                                <div id="seasons" class="tab-pane">
                                  <table class="table dataTable table-bordered table-striped table-hover">
                                    <thead>
                                        <th>SL.</th>
                                        <th>Season Name</th>
                                        <th>Start Month</th>
                                        <th>End Month</th>
                                    </thead>
                                    <tbody>
                                        @if (!$buyer->seasons->isEmpty())
                                          @foreach ($buyer->seasons as $key => $item)
                                          <tr>
                                              <td>{{ $key + 1 }}</td>
                                              <td>{{ $item->se_name }}</td>
                                              <td>{{ numberToMonth($item->se_start) }}</td>
                                              <td>{{ numberToMonth($item->se_end) }}</td>
                                          </tr>
                                          @endforeach
                                        @endif
                                    </tbody>
                                  </table>
                                </div>
                                <!-- End :: Seasons -->

                                <!-- Start :: Styles -->
                                <div id="styles" class="tab-pane">
                                    <div class="col-md-12 table-responsive">
                                      <table id="styleTable" class="table table-bordered table-striped table-hover w-100">
                                        <thead>
                                          <tr>
                                            <th>SL</th>
                                            <th>Image</th>
                                            <th><input type="text" id="product" placeholder="Product" style="width: 100px"></th>
                                            <th><input type="text" id="stl_no" placeholder="Style Reference" style="width: 100px"></th>
                                            <th>Season</th>
                                            <th><input type="text" id="brand" placeholder="Brand" style="width: 100px"></th>
                                            <th>Style Reference2</th>
                                            <th><input type="text" id="smv" placeholder="SMV" style="width: 70px"></th>
                                            <th>FOB</th>
                                            <th>Local Agent</th>
                                            <th>Style Status</th>
                                          </tr>
                                        </thead>
                                        <tbody>
  
                                        </tbody>
                                      </table>
                                    </div>
                                </div>
                                <!-- End :: Styles -->

                                <!-- Start :: Samples -->
                                <div id="samples" class="tab-pane">
                                    <div class="col-md-12">
                                        <table id="sampleTable" class="table table-bordered table-striped table-hover w-100">
                                          <thead>
                                            <tr>
                                              <th>SL</th>
                                              <th>Unit</th>
                                              <th>Style</th>
                                              <th>Sample Type</th>
                                              <th>Product</th>
                                              <th>Description</th>
                                              <th>Session</th>
                                              <th>Color</th>
                                              <th>Size</th>
                                              <th>Supplier</th>
                                              <th>Quantity</th>
                                              <th>Requisition Date</th>
                                              <th>Sample Delivery Date</th>
                                              <th>Test Send Date</th>
                                              <th>Test Status</th>
                                            </tr>
                                          </thead>
                                          <tbody>
    
                                          </tbody>
                                        </table>
                                    </div>
                                </div>
                                <!-- End :: Samples -->

                                <!-- Start :: Orders -->
                                <div id="orders" class="tab-pane">
                                    <div class="col-md-12 table-responsive">
                                        <table id="orderTable" class="table table-bordered table-striped table-hover w-100">
                                          <thead>
                                            <tr>
                                                <th>SL.</th>
                                                <th><input type="text" id="order_code" placeholder="Order No" style="width: 80px"></th>
                                                <th><input type="text" id="order_ref_no" placeholder="Order Ref. No" style="width: 75px"></th>
                                                <th>Unit</th>
                                                <th>Brand</th>
                                                <th>Season</th>
                                                <th><input type="text" id="stl_no" placeholder="Style No" style="width: 75px"></th>
                                                <th>Quantity</th>
                                                <th>Delivery Date</th>
                                                <th>FOB</th>
                                                <th>Status</th>
                                            </tr>
                                          </thead>
                                          <tbody>
    
                                          </tbody>
                                        </table>
                                    </div>
                                </div>
                                <!-- End :: Orders -->

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: Buyer Profile Section -->
    </div>
</div>
<div class="modal right fade" id="right_modal_navbar" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="right_modal_navbar">
    <div class="modal-dialog modal-lg navbar-modal" role="document" >
        <div class="modal-content">
            <div class="modal-header fixed-head">
                <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                    <i class="las la-chevron-left"></i>
                </a>
                <h5 class="modal-title right-modal-title text-center" id="navbar-title-right"> &nbsp; </h5>
            </div>
            <div class="modal-body">
                <div class="modal-content-result row px-2" id="content-result"></div>
            </div>
        </div>
    </div>
</div>
@include('merch.common.right-modal')
@endsection


@push('js')
<script type="text/javascript">
$(document).ready(function(){ 
  $('.dataTable').DataTable();

  /* Start :: Style DataTable Code */
  let style_table = $('#styleTable').DataTable({
    "processing": true, //Feature control the processing indicator
    "serverSide": true, //Feature control DataTable server side processing mode
    "order": [], //Initial no order
    "responsive": false, //Make table responsive in mobile device
    "bInfo": true, //TO show the total number of data
    "bFilter": false, //For datatable default search box show/hide
    "lengthMenu": [
        [5, 10, 15, 25, 50, 100, 1000, 10000, -1],
        [5, 10, 15, 25, 50, 100, 1000, 10000, "All"]
    ],
    "pageLength": 15, //number of data show per page
    "language": { 
        processing: `<i class="fa fa-spinner fa-spin fa-3x fa-fw text-primary"></i> `,
        emptyTable: '<strong class="text-danger">No Data Found</strong>',
        infoEmpty: '',
        zeroRecords: '<strong class="text-danger">No Data Found</strong>'
    },
    "ajax": {
        "url": "{{url('merch/setup/buyer-style-list')}}",
        "type": "POST",
        "data": function (data) {
            data.product         = $("#styleTable #product").val();
            data.stl_no      = $("#styleTable #stl_no").val();
            data.brand         = $("#styleTable #brand").val();
            data.smv       = $("#styleTable #smv").val();
            data.buyer_id       = "{{ $buyer->b_id }}";
            data._token          = "{{ csrf_token() }}";
        }
    },
    "columnDefs": [
        {
            "targets": [0,1,5,7,8,9,10],
            "className": "text-center"
        },
        {
            "targets": [1,2,3,5,7,10],
            "className": "text-center",
            "orderable":false
        },
    ],
    "dom": "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6' <'float-right'B>>>" +
        "<'row'<'col-sm-12'tr>>" +
        "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'<'float-right'p>>>",
    "buttons": [
        {
            'extend':'colvis','className':'btn btn-primary btn-sm text-white','text':'Column','columns': ':gt(0)'
        },
        {
            "extend": 'print',
            'text':'Print',
            'className':'btn btn-secondary btn-sm text-white',
            "title": "{{ $page_title }} Style List",
            "orientation": "portrait", //portrait
            "pageSize": "A4", //A3,A5,A6,legal,letter
            "exportOptions": {
              columns: function (index, data, node) {
                        return style_table.column(index).visible();
                    }
            },
            customize: function (win) {
                $(win.document.body).addClass('bg-white');
                $(win.document.body).find('table thead').css({'background':'#034d97'});
                $(win.document.body).find('table tfoot tr').css({'background-color':'#034d97'});
                $(win.document.body).find('h1').css('text-align', 'center');
                $(win.document.body).find('h1').css('font-size', '15px');
                $(win.document.body).find('table').css( 'font-size', 'inherit' );
            },
        },
        {
            "extend": 'csv',
            'text':'CSV',
            'className':'btn btn-success btn-sm text-white',
            "title": "{{ $page_title }} Style List",
            "filename": "{{ strtolower(str_replace(' ','-',$page_title)) }}-style-list",
            "exportOptions": {
                columns: ':visible:not(:eq(1))' 
            }
        },
        {
            "extend": 'excel',
            'text':'Excel',
            'className':'btn btn-warning btn-sm text-white',
            "title": "{{ $page_title }} List",
            "filename": "{{ strtolower(str_replace(' ','-',$page_title)) }}-style-list",
            "exportOptions": {
                columns: ':visible:not(:eq(1))' 
            }
        },
        {
            "extend": 'pdf',
            'text':'PDF',
            'className':'btn btn-primary btn-sm text-white',
            "title": "{{ $page_title }} List",
            "filename": "{{ strtolower(str_replace(' ','-',$page_title)) }}-list",
            "orientation": "portrait", //portrait
            "filename": "{{ strtolower(str_replace(' ','-',$page_title)) }}-style-list",
            "exportOptions": {
                columns: ':visible:not(:eq(1))' 
            },
            customize: function(doc) {
                doc.defaultStyle.fontSize = 7; //<-- set fontsize to 16 instead of 10 
                doc.styles.tableHeader.fontSize = 7;
                doc.pageMargins = [5,5,5,5];
            }  
        },
    ],
  });
  $('#styleTable #product,#styleTable #stl_no,#styleTable #brand,#styleTable #smv').on('keyup',function(){
    style_table.ajax.reload();
  });
  
  /* End :: Style DataTable Code */

  /* Start :: Sample DataTable Code */
  let sample_table = $('#sampleTable').DataTable({
    "processing": true, //Feature control the processing indicator
    "serverSide": true, //Feature control DataTable server side processing mode
    "order": [], //Initial no order
    "responsive": false, //Make table responsive in mobile device
    "bInfo": true, //TO show the total number of data
    "bFilter": false, //For datatable default search box show/hide
    "lengthMenu": [
        [5, 10, 15, 25, 50, 100, 1000, 10000, -1],
        [5, 10, 15, 25, 50, 100, 1000, 10000, "All"]
    ],
    "pageLength": 15, //number of data show per page
    "language": { 
        processing: `<i class="fa fa-spinner fa-spin fa-3x fa-fw text-primary"></i> `,
        emptyTable: '<strong class="text-danger">No Data Found</strong>',
        infoEmpty: '',
        zeroRecords: '<strong class="text-danger">No Data Found</strong>'
    },
    "ajax": {
        "url": "{{url('merch/setup/buyer-sample-list')}}",
        "type": "POST",
        "data": function (data) {
            data.product         = $("#sampleTable #product").val();
            data.stl_no      = $("#sampleTable #stl_no").val();
            data.season        = $("#sampleTable #season").val();
            data.brand         = $("#sampleTable #brand").val();
            data.smv       = $("#sampleTable #smv").val();
            data.buyer_id       = "{{ $buyer->b_id }}";
            data._token          = "{{ csrf_token() }}";
        }
    },
    "columnDefs": [
        {
            "targets": [0,6,7,8,10,11,12,13,14],
            "className": "text-center"
        },
    ],
    "dom": "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6' <'float-right'B>>>" +
        "<'row'<'col-sm-12'tr>>" +
        "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'<'float-right'p>>>",
    "buttons": [
        {
            'extend':'colvis','className':'btn btn-primary btn-sm text-white','text':'Column','columns': ':gt(0)'
        },
        {
            "extend": 'print',
            'text':'Print',
            'className':'btn btn-secondary btn-sm text-white',
            "title": "{{ $page_title }} Style List",
            "orientation": "portrait", //portrait
            "pageSize": "A4", //A3,A5,A6,legal,letter
            "exportOptions": {
              columns: function (index, data, node) {
                        return sample_table.column(index).visible();
                    }
            },
            customize: function (win) {
                $(win.document.body).addClass('bg-white');
                $(win.document.body).find('table thead').css({'background':'#034d97'});
                $(win.document.body).find('table tfoot tr').css({'background-color':'#034d97'});
                $(win.document.body).find('h1').css('text-align', 'center');
                $(win.document.body).find('h1').css('font-size', '15px');
                $(win.document.body).find('table').css( 'font-size', 'inherit' );
            },
        },
        {
            "extend": 'csv',
            'text':'CSV',
            'className':'btn btn-success btn-sm text-white',
            "title": "{{ $page_title }} Style List",
            "filename": "{{ strtolower(str_replace(' ','-',$page_title)) }}-style-list",
            "exportOptions": {
                columns: function (index, data, node) {
                        return sample_table.column(index).visible();
                    }
            }
        },
        {
            "extend": 'excel',
            'text':'Excel',
            'className':'btn btn-warning btn-sm text-white',
            "title": "{{ $page_title }} List",
            "filename": "{{ strtolower(str_replace(' ','-',$page_title)) }}-style-list",
            "exportOptions": {
                columns: function (index, data, node) {
                        return sample_table.column(index).visible();
                    }
            }
        },
        {
            "extend": 'pdf',
            'text':'PDF',
            'className':'btn btn-primary btn-sm text-white',
            "title": "{{ $page_title }} List",
            "filename": "{{ strtolower(str_replace(' ','-',$page_title)) }}-list",
            "orientation": "portrait", //portrait
            "filename": "{{ strtolower(str_replace(' ','-',$page_title)) }}-style-list",
            "exportOptions": {
                columns: function (index, data, node) {
                        return sample_table.column(index).visible();
                    }
            },
            customize: function(doc) {
                doc.defaultStyle.fontSize = 7; //<-- set fontsize to 16 instead of 10 
                doc.styles.tableHeader.fontSize = 7;
                doc.pageMargins = [5,5,5,5];
            }  
        },
    ],
  });
  /* End :: Style DataTable Code */

  /* Start :: Sample DataTable Code */
  let order_table = $('#orderTable').DataTable({
    "processing": true, //Feature control the processing indicator
    "serverSide": true, //Feature control DataTable server side processing mode
    "order": [], //Initial no order
    "responsive": false, //Make table responsive in mobile device
    "bInfo": true, //TO show the total number of data
    "bFilter": false, //For datatable default search box show/hide
    "lengthMenu": [
        [5, 10, 15, 25, 50, 100, 1000, 10000, -1],
        [5, 10, 15, 25, 50, 100, 1000, 10000, "All"]
    ],
    "pageLength": 15, //number of data show per page
    "language": { 
        processing: `<i class="fa fa-spinner fa-spin fa-3x fa-fw text-primary"></i> `,
        emptyTable: '<strong class="text-danger">No Data Found</strong>',
        infoEmpty: '',
        zeroRecords: '<strong class="text-danger">No Data Found</strong>'
    },
    "ajax": {
        "url": "{{url('merch/setup/buyer-order-list')}}",
        "type": "POST",
        "data": function (data) {
            data.order_code         = $("#orderTable #order_code").val();
            data.order_ref_no         = $("#orderTable #order_ref_no").val();
            data.stl_no      = $("#orderTable #stl_no").val();
            data.buyer_id       = "{{ $buyer->b_id }}";
            data._token          = "{{ csrf_token() }}";
        }
    },
    "columnDefs": [
        {
            "targets": [0,1,2,4,5,7,8,9,10],
            "className": "text-center"
        },
        {
            "targets": [1,2,4,6],
            "orderable": false
        },
    ],
    "dom": "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6' <'float-right'B>>>" +
        "<'row'<'col-sm-12'tr>>" +
        "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'<'float-right'p>>>",
    "buttons": [
        {
            'extend':'colvis','className':'btn btn-primary btn-sm text-white','text':'Column','columns': ':gt(0)'
        },
        {
            "extend": 'print',
            'text':'Print',
            'className':'btn btn-secondary btn-sm text-white',
            "title": "{{ $page_title }} Style List",
            "orientation": "portrait", //portrait
            "pageSize": "A4", //A3,A5,A6,legal,letter
            "exportOptions": {
              columns: function (index, data, node) {
                        return order_table.column(index).visible();
                    }
            },
            customize: function (win) {
                $(win.document.body).addClass('bg-white');
                $(win.document.body).find('table thead').css({'background':'#034d97'});
                $(win.document.body).find('table tfoot tr').css({'background-color':'#034d97'});
                $(win.document.body).find('h1').css('text-align', 'center');
                $(win.document.body).find('h1').css('font-size', '15px');
                $(win.document.body).find('table').css( 'font-size', 'inherit' );
            },
        },
        {
            "extend": 'csv',
            'text':'CSV',
            'className':'btn btn-success btn-sm text-white',
            "title": "{{ $page_title }} Style List",
            "filename": "{{ strtolower(str_replace(' ','-',$page_title)) }}-style-list",
            "exportOptions": {
                columns: function (index, data, node) {
                        return order_table.column(index).visible();
                    }
            }
        },
        {
            "extend": 'excel',
            'text':'Excel',
            'className':'btn btn-warning btn-sm text-white',
            "title": "{{ $page_title }} List",
            "filename": "{{ strtolower(str_replace(' ','-',$page_title)) }}-style-list",
            "exportOptions": {
                columns: function (index, data, node) {
                        return order_table.column(index).visible();
                    }
            }
        },
        {
            "extend": 'pdf',
            'text':'PDF',
            'className':'btn btn-primary btn-sm text-white',
            "title": "{{ $page_title }} List",
            "filename": "{{ strtolower(str_replace(' ','-',$page_title)) }}-list",
            "orientation": "portrait", //portrait
            "filename": "{{ strtolower(str_replace(' ','-',$page_title)) }}-style-list",
            "exportOptions": {
                columns: function (index, data, node) {
                        return order_table.column(index).visible();
                    }
            },
            customize: function(doc) {
                doc.defaultStyle.fontSize = 7; //<-- set fontsize to 16 instead of 10 
                doc.styles.tableHeader.fontSize = 7;
                doc.pageMargins = [5,5,5,5];
            }  
        },
    ],

  });
  $('#orderTable #order_code,#orderTable #stl_no,#orderTable #order_ref_no').on('keyup',function(){
    order_table.ajax.reload();
  });
  /* End :: Style DataTable Code */

    $(document).on('click', '.add-new', function() {
        type = $(this).data('type');
        $('#right_modal_item').modal('show');
        $('#modal-title-right').html(type);
        $("#right_modal_item #content-result").html(loaderContent);
        var id = $(this).data('orderid');
        var url = '/merch/orders/'+id;
        $.ajax({
            type: "GET",
            data: { view_type: type },
            url: "{{ url('/')}}"+url,
            success: function(response)
            {
            // console.log(response);
            if(response !== 'error'){
                $('#right_modal_item #content-result').html(response);
                $('.filter').select2({
                    dropdownParent: $('#right_modal_item')
                });
            }else{
                $('#right_modal_item #content-result').html('<h4 class="text-center">Something wrong, please close and try again!</h4>');
            }
            },
            error: function (reject) {
            console.log(reject);
            }
        });
        
    });

}); 
function showCostingApprovalHistory(stl_id) //
{
    $('#right_modal_navbar').modal('hide');
    $("#right-modal-title").html('Style Costing Approval History');
    $('#right_modal_navbar').modal('show');
    $("#content-result").html(loaderContent);
    $.ajax({
        url: "{{ url('merch/style/style-costing-history') }}/"+stl_id,
        type: "GET",
        success: function(response){
            $("#content-result").empty().html(response);
        }
    });
}
function showChangeApprovalHistory(order_id) //
{
    $('#right_modal_navbar').modal('hide');
    $("#right-modal-title").html('Order Unit Change Approval History');
    $('#right_modal_navbar').modal('show');
    $("#right_modal_navbar #content-result").html(loaderContent);
    $.ajax({
        url: "{{ url('merch/orders/approval-history') }}/"+order_id,
        type: "GET",
        success: function(response){
            $("#right_modal_navbar #content-result").empty().html(response);
        }
    });
}
</script>
@endpush